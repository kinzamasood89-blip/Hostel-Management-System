<?php
declare(strict_types=1);

final class BackupController extends Controller
{
    private array $tableOrder = [
        'roles', 'users', 'students', 'staff', 'rooms', 'room_applications',
        'room_allocations', 'fees', 'payments', 'attendance', 'movements',
        'complaints', 'visitors', 'facilities', 'maintenance_records',
        'notifications', 'reports_log',
    ];

    public function index(): void
    {
        Auth::requireRole(['admin']);
        if (!is_dir(BACKUP_PATH)) {
            @mkdir(BACKUP_PATH, 0755, true);
        }
        $files = [];
        foreach (glob(BACKUP_PATH . '/*.sql') ?: [] as $path) {
            $files[] = [
                'name' => basename($path),
                'size' => filesize($path),
                'mtime' => filemtime($path),
            ];
        }
        usort($files, fn($a, $b) => $b['mtime'] <=> $a['mtime']);

        $this->render('backup/index', [
            'pageTitle' => 'Backup & Recovery',
            'files' => $files,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('backup/index');
        }
        Csrf::requireValid();

        if (!is_dir(BACKUP_PATH)) {
            @mkdir(BACKUP_PATH, 0755, true);
        }
        $pdo = Database::getInstance()->getConnection();
        $filename = 'backup_' . date('Ymd_His') . '.sql';
        $fullPath = BACKUP_PATH . '/' . $filename;

        $sql = "-- Hostel Management System Pure-PHP SQL Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($this->tableOrder as $table) {
            $createStmt = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch();
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createStmt['Create Table'] . ";\n\n";

            $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll();
            if ($rows) {
                $cols = array_map(fn($c) => "`{$c}`", array_keys($rows[0]));
                $colList = implode(', ', $cols);
                foreach ($rows as $row) {
                    $vals = [];
                    foreach ($row as $val) {
                        $vals[] = $val === null ? 'NULL' : $pdo->quote((string)$val);
                    }
                    $sql .= "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        file_put_contents($fullPath, $sql);
        Flash::set('success', "Backup created: {$filename}");
        redirect('backup/index');
    }

    public function download(): void
    {
        Auth::requireRole(['admin']);
        $name = basename((string)($_GET['file'] ?? ''));
        $path = BACKUP_PATH . '/' . $name;
        if ($name === '' || !preg_match('/^[a-zA-Z0-9_.-]+\.sql$/', $name) || !is_file($path)) {
            Flash::set('error', 'Backup file not found.');
            redirect('backup/index');
        }
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function restore(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('backup/index');
        }
        Csrf::requireValid();

        $sqlContent = '';
        if (!empty($_FILES['sql_file']['tmp_name']) && is_uploaded_file($_FILES['sql_file']['tmp_name'])) {
            $sqlContent = (string)file_get_contents($_FILES['sql_file']['tmp_name']);
        } elseif (!empty($_POST['backup_file'])) {
            $name = basename((string)$_POST['backup_file']);
            $path = BACKUP_PATH . '/' . $name;
            if (preg_match('/^[a-zA-Z0-9_.-]+\.sql$/', $name) && is_file($path)) {
                $sqlContent = (string)file_get_contents($path);
            }
        }

        if (trim($sqlContent) === '') {
            Flash::set('error', 'Please select a valid .sql backup file to restore.');
            redirect('backup/index');
        }

        $pdo = Database::getInstance()->getConnection();
        try {
            $statements = $this->splitSqlStatements($sqlContent);
            foreach ($statements as $stmtSql) {
                $pdo->exec($stmtSql);
            }
            Flash::set('success', 'Database restored successfully.');
        } catch (Throwable $e) {
            log_error($e);
            Flash::set('error', 'Restore failed: ' . $e->getMessage());
        }
        redirect('backup/index');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('backup/index');
        }
        Csrf::requireValid();

        $name = basename((string)($_POST['file'] ?? ''));
        $baseDir = realpath(BACKUP_PATH);
        $target = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $name) : false;

        if (
            $name === '' ||
            !preg_match('/^[a-zA-Z0-9_.-]+\.sql$/', $name) ||
            !$baseDir ||
            !$target ||
            !str_starts_with($target, $baseDir . DIRECTORY_SEPARATOR) ||
            !is_file($target)
        ) {
            Flash::set('error', 'Invalid backup file.');
            redirect('backup/index');
        }

        if (@unlink($target)) {
            Flash::set('success', "Backup deleted: {$name}");
        } else {
            Flash::set('error', 'Could not delete backup file.');
        }
        redirect('backup/index');
    }

    private function splitSqlStatements(string $sql): array
    {
        $statements = [];
        $current = '';
        $inSingleQuote = false;
        $escaped = false;
        $lines = preg_split("/\r\n|\n|\r/", $sql);

        foreach ($lines as $line) {
            $trimmed = ltrim($line);
            if (!$inSingleQuote && ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#'))) {
                continue;
            }
            $len = strlen($line);
            for ($i = 0; $i < $len; $i++) {
                $ch = $line[$i];
                if ($escaped) {
                    $current .= $ch;
                    $escaped = false;
                    continue;
                }
                if ($ch === '\\' && $inSingleQuote) {
                    $current .= $ch;
                    $escaped = true;
                    continue;
                }
                if ($ch === "'") {
                    $inSingleQuote = !$inSingleQuote;
                    $current .= $ch;
                    continue;
                }
                if ($ch === ';' && !$inSingleQuote) {
                    if (trim($current) !== '') {
                        $statements[] = trim($current);
                    }
                    $current = '';
                    continue;
                }
                $current .= $ch;
            }
            $current .= "\n";
        }
        if (trim($current) !== '') {
            $statements[] = trim($current);
        }
        return $statements;
    }
}
