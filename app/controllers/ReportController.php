<?php
declare(strict_types=1);

final class ReportController extends Controller
{
    private function buildReportData(string $type, string $status, string $fromDate, string $toDate): array
    {
        $dao = new ReportDAO();
        return match ($type) {
            'students' => [
                'title' => 'Student Records Report',
                'headers' => ['Roll No', 'Name', 'Program', 'Phone', 'Guardian', 'Guardian Phone', 'Status', 'Room'],
                'rows' => $dao->studentReport($status),
            ],
            'rooms' => [
                'title' => 'Room Occupancy Report',
                'headers' => ['Room No', 'Capacity', 'Occupied', 'Free Beds', 'Status', 'Occupants'],
                'rows' => $dao->roomOccupancyReport($status),
            ],
            'fees' => [
                'title' => 'Fee Status Report',
                'headers' => ['Roll No', 'Student', 'Title', 'Total', 'Paid', 'Remaining', 'Status', 'Due Date', 'Paid Date'],
                'rows' => $dao->feeStatusReport($status),
            ],
            'attendance' => [
                'title' => "Attendance Report ({$fromDate} to {$toDate})",
                'headers' => ['Date', 'Roll No', 'Student', 'Status', 'Remarks'],
                'rows' => $dao->attendanceReport($fromDate, $toDate),
            ],
            'complaints' => [
                'title' => 'Complaints Report',
                'headers' => ['ID', 'Roll No', 'Student', 'Category', 'Subject', 'Status', 'Remarks', 'Created At'],
                'rows' => $dao->complaintsReport($status),
            ],
            'visitors' => [
                'title' => "Visitors Report ({$fromDate} to {$toDate})",
                'headers' => ['Date', 'Visitor Name', 'Visitor Phone', 'Roll No', 'Student', 'Purpose', 'In', 'Out', 'Status'],
                'rows' => $dao->visitorsReport($fromDate, $toDate),
            ],
            default => [
                'title' => 'Student Records Report',
                'headers' => ['Roll No', 'Name', 'Program', 'Phone', 'Guardian', 'Guardian Phone', 'Status', 'Room'],
                'rows' => $dao->studentReport($status),
            ],
        };
    }

    public function index(): void
    {
        Auth::requireRole(['admin']);
        $type = trim((string)($_GET['type'] ?? 'students'));
        $status = trim((string)($_GET['status'] ?? ''));
        $fromDate = trim((string)($_GET['from_date'] ?? date('Y-m-d', strtotime('-30 days'))));
        $toDate = trim((string)($_GET['to_date'] ?? date('Y-m-d')));

        $allowedTypes = ['students', 'rooms', 'fees', 'attendance', 'complaints', 'visitors'];
        if (!in_array($type, $allowedTypes, true)) {
            $type = 'students';
        }

        $report = $this->buildReportData($type, $status, $fromDate, $toDate);
        $dao = new ReportDAO();
        if (isset($_GET['generate'])) {
            $dao->logReport($type, (int)Auth::id());
        }
        $logs = $dao->recentLogs(10);

        $this->render('reports/index', [
            'pageTitle' => 'Reports',
            'type' => $type,
            'status' => $status,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'report' => $report,
            'logs' => $logs,
        ]);
    }

    public function exportCsv(): void
    {
        Auth::requireRole(['admin']);
        $type = trim((string)($_GET['type'] ?? 'students'));
        $status = trim((string)($_GET['status'] ?? ''));
        $fromDate = trim((string)($_GET['from_date'] ?? date('Y-m-d', strtotime('-30 days'))));
        $toDate = trim((string)($_GET['to_date'] ?? date('Y-m-d')));

        $report = $this->buildReportData($type, $status, $fromDate, $toDate);
        (new ReportDAO())->logReport($type . '_csv', (int)Auth::id());

        $filename = 'hostel_' . preg_replace('/[^a-z0-9_]/', '', $type) . '_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fputcsv($out, $report['headers']);
        foreach ($report['rows'] as $row) {
            fputcsv($out, array_values($row));
        }
        fclose($out);
        exit;
    }
}
