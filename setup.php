<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/EventDispatcher.php';

spl_autoload_register(function (string $class): void {
    $classMap = [
        'StandardFeeStrategy' => __DIR__ . '/app/strategies/FeeStrategy.php',
        'FirstAvailableStrategy' => __DIR__ . '/app/strategies/RoomAllotmentStrategy.php',
        'LeastOccupiedStrategy' => __DIR__ . '/app/strategies/RoomAllotmentStrategy.php',
    ];
    if (isset($classMap[$class]) && file_exists($classMap[$class])) {
        require_once $classMap[$class];
        return;
    }
    foreach (['app/dao/', 'app/factories/', 'app/strategies/', 'app/observers/'] as $dir) {
        $file = __DIR__ . '/' . $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$lockFile = STORAGE_PATH . '/installed.lock';
if (file_exists($lockFile)) {
    $msg = 'Setup is already locked (storage/installed.lock exists). Remove the lock file only if you intentionally want to reinstall.';
    if (PHP_SAPI === 'cli') {
        echo $msg . PHP_EOL;
        exit(0);
    }
    http_response_code(403);
    echo '<!DOCTYPE html><html><body style="font-family:Arial,sans-serif;padding:40px;"><h2>Already Installed</h2><p>' . e($msg) . '</p><p><a href="index.php?r=auth/login">Go to Login</a></p></body></html>';
    exit;
}

if (!is_dir(STORAGE_PATH)) {
    mkdir(STORAGE_PATH, 0755, true);
}
if (!is_dir(BACKUP_PATH)) {
    mkdir(BACKUP_PATH, 0755, true);
}
if (!file_exists(MAIL_LOG)) {
    file_put_contents(MAIL_LOG, '');
}

try {
    $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $schemaSql = (string)file_get_contents(__DIR__ . '/database/schema.sql');
    foreach (array_filter(array_map('trim', explode(';', $schemaSql))) as $stmt) {
        if ($stmt !== '' && !str_starts_with($stmt, '--')) {
            $pdo->exec($stmt);
        }
    }

    // Now wire singleton Database + EventDispatcher
    $db = Database::getInstance()->getConnection();
    $dispatcher = EventDispatcher::getInstance();
    $dispatcher->attach('RoomAllocated', new NotificationObserver());
    $dispatcher->attach('ComplaintStatusChanged', new NotificationObserver());
    $dispatcher->attach('PaymentRecorded', new NotificationObserver());

    // Seed roles
    $roleStmt = $db->prepare('INSERT IGNORE INTO roles (name) VALUES (?)');
    foreach (['admin', 'warden', 'accounts', 'security', 'student'] as $r) {
        $roleStmt->execute([$r]);
    }

    // Only seed demo records if users table is empty
    $userCount = (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($userCount === 0) {
        UserFactory::create('admin', [
            'username' => 'admin', 'email' => 'admin@uoc.edu.pk', 'password' => 'Admin@123',
            'full_name' => 'Muhammad Tariq', 'phone' => '03001112201',
            'staff_code' => 'ADM-001', 'designation' => 'Hostel Administrator',
        ]);
        $wardenId = UserFactory::create('warden', [
            'username' => 'warden', 'email' => 'warden@uoc.edu.pk', 'password' => 'Warden@123',
            'full_name' => 'Bilal Umer', 'phone' => '03001112202',
            'staff_code' => 'WRD-001', 'designation' => 'Hostel Warden',
        ]);
        $accountsId = UserFactory::create('accounts', [
            'username' => 'accounts', 'email' => 'accounts@uoc.edu.pk', 'password' => 'Accounts@123',
            'full_name' => 'Sanaullah Khan', 'phone' => '03001112203',
            'staff_code' => 'ACC-001', 'designation' => 'Accounts Officer',
        ]);
        $securityId = UserFactory::create('security', [
            'username' => 'security', 'email' => 'security@uoc.edu.pk', 'password' => 'Security@123',
            'full_name' => 'Imran Ali', 'phone' => '03001112204',
            'staff_code' => 'SEC-001', 'designation' => 'Gate Supervisor',
        ]);

        // 10 students (first 5 with login accounts)
        $studentDao = new StudentDAO();
        $studentIds = [];
        $studentData = [
            ['22-CS-101', 'Kinza Masood', 'BS Computer Science', '03110001001', 'Masood Ahmed', '03001230001', 'Chakwal City'],
            ['22-CS-102', 'Ayesha Touqeer', 'BS Computer Science', '03110001002', 'Touqeer Hussain', '03001230002', 'Talagang'],
            ['22-CS-103', 'Asma Shahid', 'BS Computer Science', '03110001003', 'Shahid Mahmood', '03001230003', 'Rawalpindi'],
            ['22-CS-104', 'Noorulain Fatima', 'BS Software Eng.', '03110001004', 'Zafar Iqbal', '03001230004', 'Jhelum'],
            ['22-CS-105', 'Tayyiba Ali', 'BS Software Eng.', '03110001005', 'Ali Raza', '03001230005', 'Attock'],
            ['22-IT-106', 'Arooba Khalid', 'BS Information Tech.', '03110001006', 'Khalid Mehmood', '03001230006', 'Kallar Kahar'],
            ['22-IT-107', 'Hamza Tariq', 'BS Information Tech.', '03110001007', 'Tariq Aziz', '03001230007', 'Sargodha'],
            ['22-CS-108', 'Usman Farooq', 'BS Computer Science', '03110001008', 'Farooq Azam', '03001230008', 'Mianwali'],
            ['22-CS-109', 'Zainab Nawaz', 'BS Data Science', '03110001009', 'Nawaz Sharif', '03001230009', 'Lahore'],
            ['22-CS-110', 'Saad Abdullah', 'BS Computer Science', '03110001010', 'Abdullah Khan', '03001230010', 'Islamabad'],
        ];

        $studentUserIds = [];
        foreach ($studentData as $idx => $sd) {
            if ($idx < 5) {
                $num = $idx + 1;
                $uid = UserFactory::create('student', [
                    'username' => 'student' . $num,
                    'email' => "student{$num}@uoc.edu.pk",
                    'password' => 'Student@123',
                    'full_name' => $sd[1],
                    'phone' => $sd[3],
                    'roll_no' => $sd[0],
                    'program' => $sd[2],
                    'guardian_name' => $sd[4],
                    'guardian_phone' => $sd[5],
                    'address' => $sd[6],
                ]);
                $studentUserIds[] = $uid;
                $st = $studentDao->findByUserId($uid);
                $studentIds[] = (int)$st['id'];
            } else {
                $studentIds[] = $studentDao->insert([
                    'roll_no' => $sd[0], 'name' => $sd[1], 'program' => $sd[2],
                    'phone' => $sd[3], 'guardian_name' => $sd[4], 'guardian_phone' => $sd[5],
                    'address' => $sd[6], 'status' => 'Active',
                ]);
            }
        }

        // 8 rooms (mix of capacity 1, 2, 3, 4; one Maintenance; one full Occupied)
        $roomDao = new RoomDAO();
        $rA101 = $roomDao->insert('A-101', 1, 'Available');
        $rA102 = $roomDao->insert('A-102', 2, 'Available');
        $rA103 = $roomDao->insert('A-103', 2, 'Available');
        $rB201 = $roomDao->insert('B-201', 3, 'Available');
        $rB202 = $roomDao->insert('B-202', 3, 'Available');
        $rC301 = $roomDao->insert('C-301', 4, 'Available');
        $rC302 = $roomDao->insert('C-302', 4, 'Available');
        $roomDao->insert('M-101', 2, 'Maintenance');

        // Allocate rooms (A-101 becomes full Occupied)
        $allocDao = new AllocationDAO();
        $allocDao->assignRoom($studentIds[0], $rA101, $wardenId);
        $allocDao->assignRoom($studentIds[1], $rA102, $wardenId);
        $allocDao->assignRoom($studentIds[2], $rB201, $wardenId);
        $allocDao->assignRoom($studentIds[5], $rB201, $wardenId);

        // Pending room application for student4
        $allocDao->createApplication($studentIds[3], $rA103, 'Prefer quiet study room on 1st floor');

        // Fees (Unpaid, Partial, Paid) and Payments
        $feeDao = new FeeDAO();
        $payDao = new PaymentDAO();
        $f1 = $feeDao->insert($studentIds[0], 'Fall 2026 Hostel Fee', 25000.00, date('Y-m-d', strtotime('+10 days')));
        $payDao->recordPayment($f1, 25000.00, 'Bank Transfer', $accountsId);

        $f2 = $feeDao->insert($studentIds[1], 'Fall 2026 Hostel Fee', 18000.00, date('Y-m-d', strtotime('+5 days')));
        $payDao->recordPayment($f2, 10000.00, 'Cash', $accountsId);

        $feeDao->insert($studentIds[2], 'Fall 2026 Hostel Fee', 14000.00, date('Y-m-d', strtotime('-2 days')));
        $feeDao->insert($studentIds[3], 'Fall 2026 Hostel Fee', 15000.00, date('Y-m-d', strtotime('+20 days')));

        // 7 days of attendance
        $attDao = new AttendanceDAO();
        for ($d = 6; $d >= 0; $d--) {
            $date = date('Y-m-d', strtotime("-{$d} days"));
            $entries = [];
            foreach ($studentIds as $idx => $sid) {
                $status = ($d === 2 && $idx === 1) ? 'Absent' : (($d === 1 && $idx === 2) ? 'Leave' : 'Present');
                $entries[$sid] = ['status' => $status, 'remarks' => ''];
            }
            $attDao->saveDayBulk($date, $entries, $wardenId);
        }

        // 4 complaints in different statuses
        $compDao = new ComplaintDAO();
        $c1 = $compDao->create($studentIds[0], 'Room', 'Ceiling fan noise', 'Fan in A-101 makes loud humming noise at high speed.');
        $compDao->updateStatus($c1, 'Resolved', 'Electrician replaced capacitor and oiled bearing.', $wardenId);

        $c2 = $compDao->create($studentIds[1], 'Facilities', 'Slow Wi-Fi in Block A', 'Wi-Fi drops frequently in the evening.');
        $compDao->updateStatus($c2, 'In Progress', 'IT technician inspecting Block A router.', $wardenId);

        $compDao->create($studentIds[2], 'Hostel Services', 'Mess dinner timing', 'Requesting dinner service extension until 9:30 PM.');
        $compDao->create($studentIds[3], 'Other', 'Laundry token machine', 'Token dispenser near ground floor needs refill.');

        // 4 visitors
        $visDao = new VisitorDAO();
        $visDao->create([
            'visitor_name' => 'Masood Ahmed', 'visitor_phone' => '03001230001',
            'student_id' => $studentIds[0], 'purpose' => 'Family visit',
            'visit_date' => date('Y-m-d'), 'registered_by' => $studentUserIds[0], 'status' => 'Expected',
        ]);
        $v2 = $visDao->create([
            'visitor_name' => 'Hussain Ali', 'visitor_phone' => '03005551234',
            'student_id' => $studentIds[1], 'purpose' => 'Delivering books',
            'visit_date' => date('Y-m-d'), 'time_in' => '10:30:00', 'registered_by' => $securityId, 'status' => 'Checked In',
        ]);
        $visDao->create([
            'visitor_name' => 'Tariq Mahmood', 'visitor_phone' => '03005559876',
            'student_id' => $studentIds[2], 'purpose' => 'Guardian meeting',
            'visit_date' => date('Y-m-d', strtotime('-1 day')), 'time_in' => '14:00:00', 'time_out' => '15:15:00',
            'registered_by' => $securityId, 'status' => 'Checked Out',
        ]);
        $visDao->create([
            'visitor_name' => 'Zafar Iqbal', 'visitor_phone' => '03001230004',
            'student_id' => $studentIds[3], 'purpose' => 'Semester luggage pickup',
            'visit_date' => date('Y-m-d', strtotime('+1 day')), 'registered_by' => $studentUserIds[3], 'status' => 'Expected',
        ]);

        // Sample student gate movements
        $movDao = new MovementDAO();
        $movDao->log($studentIds[0], 'OUT', $securityId, 'Going to main campus library');
        $movDao->log($studentIds[0], 'IN', $securityId, 'Returned to hostel');
        $movDao->log($studentIds[2], 'OUT', $securityId, 'City market');

        // 5 facilities and 2 maintenance records
        $facDao = new FacilityDAO();
        $fac1 = $facDao->insertFacility('Block A Wi-Fi Router', 'High-speed dual-band access point on 1st floor', 'Under Maintenance');
        $fac2 = $facDao->insertFacility('Ground Floor Water Cooler', 'Filtered chilled drinking water dispenser', 'Working');
        $fac3 = $facDao->insertFacility('Standby Power Generator', '50kVA diesel backup generator', 'Working');
        $fac4 = $facDao->insertFacility('Hostel Mess Hall AC', 'Central air cooling unit in dining hall', 'Working');
        $fac5 = $facDao->insertFacility('Common Room Smart TV', '55-inch LED TV in student lounge', 'Out of Order');

        $facDao->addMaintenance($fac1, 'Intermittent packet loss during peak hours', 'In Progress', date('Y-m-d', strtotime('-2 days')), null, $wardenId);
        $facDao->addMaintenance($fac5, 'HDMI board failure', 'Open', date('Y-m-d', strtotime('-1 day')), null, $wardenId);

        // Welcome notifications
        $notifDao = new NotificationDAO();
        foreach ($studentUserIds as $uid) {
            $notifDao->create($uid, 'Welcome to the University of Chakwal Hostel Portal.');
        }
    }

    file_put_contents($lockFile, 'Installed on ' . date('Y-m-d H:i:s'));

    if (PHP_SAPI === 'cli') {
        echo "Hostel Management System installed and seeded successfully." . PHP_EOL;
        exit(0);
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Setup Complete - <?= e(APP_NAME) ?></title>
      <link rel="stylesheet" href="public/css/style.css">
    </head>
    <body style="padding:40px; max-width:640px; margin:auto;">
      <div class="card">
        <h1>Installation Complete</h1>
        <p>Database <code>hostel_db</code> was created, schema imported, seed data loaded, and <code>storage/installed.lock</code> written.</p>
        <p><strong>Demo Logins:</strong></p>
        <ul>
          <li>Admin: <code>admin</code> / <code>Admin@123</code></li>
          <li>Warden: <code>warden</code> / <code>Warden@123</code></li>
          <li>Accounts: <code>accounts</code> / <code>Accounts@123</code></li>
          <li>Security: <code>security</code> / <code>Security@123</code></li>
          <li>Students: <code>student1</code> .. <code>student5</code> / <code>Student@123</code></li>
        </ul>
        <a href="index.php?r=auth/login" class="btn">Proceed to Login</a>
      </div>
    </body>
    </html>
    <?php
} catch (Throwable $e) {
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Setup failed: ' . $e->getMessage() . PHP_EOL);
        exit(1);
    }
    http_response_code(500);
    echo 'Setup failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
