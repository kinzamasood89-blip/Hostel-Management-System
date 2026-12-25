<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Run via CLI: php tests/smoke_test.php');
}

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/core/helpers.php';
require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/EventDispatcher.php';

spl_autoload_register(function (string $class): void {
    $classMap = [
        'StandardFeeStrategy' => dirname(__DIR__) . '/app/strategies/FeeStrategy.php',
        'FirstAvailableStrategy' => dirname(__DIR__) . '/app/strategies/RoomAllotmentStrategy.php',
        'LeastOccupiedStrategy' => dirname(__DIR__) . '/app/strategies/RoomAllotmentStrategy.php',
    ];
    if (isset($classMap[$class]) && file_exists($classMap[$class])) {
        require_once $classMap[$class];
        return;
    }
    foreach (['app/dao/', 'app/factories/', 'app/strategies/', 'app/observers/'] as $dir) {
        $file = dirname(__DIR__) . '/' . $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$dispatcher = EventDispatcher::getInstance();
$notifObserver = new NotificationObserver();
$dispatcher->attach('RoomAllocated', $notifObserver);
$dispatcher->attach('ComplaintStatusChanged', $notifObserver);
$dispatcher->attach('PaymentRecorded', $notifObserver);

$db = Database::getInstance()->getConnection();
$passed = 0;
$failed = 0;

function check(string $name, bool $cond, string $detail = ''): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "[PASS] {$name}" . PHP_EOL;
    } else {
        $failed++;
        echo "[FAIL] {$name}" . ($detail !== '' ? " -> {$detail}" : '') . PHP_EOL;
    }
}

// Cleanup IDs created during test run
$cleanup = [
    'allocations' => [],
    'rooms' => [],
    'students' => [],
    'users' => [],
    'fees' => [],
    'attendance' => [],
    'complaints' => [],
];

try {
    $admin = (new UserDAO())->findByUsernameOrEmail('admin');
    $adminId = (int)$admin['id'];

    // 1. Login success with correct password, failure with wrong password
    $okLogin = Auth::verifyCredentials('admin', 'Admin@123');
    $badLogin = Auth::verifyCredentials('admin', 'WrongPassword999');
    check('1. Login success with valid password & failure with wrong password', $okLogin !== null && $badLogin === null);

    // Create dedicated test student + rooms for isolated tests
    $suffix = (string)time();
    $stuUserId = UserFactory::create('student', [
        'username' => 'smokestu_' . $suffix,
        'email' => "smokestu_{$suffix}@uoc.edu.pk",
        'password' => 'Pass@123',
        'full_name' => 'Smoke Test Student',
        'phone' => '03009998877',
        'roll_no' => 'SMK-' . $suffix,
    ]);
    $cleanup['users'][] = $stuUserId;
    $stu = (new StudentDAO())->findByUserId($stuUserId);
    $stuId = (int)$stu['id'];
    $cleanup['students'][] = $stuId;

    $roomDao = new RoomDAO();
    $fullRoomId = $roomDao->insert('SMK-FULL-' . $suffix, 1, 'Available');
    $availRoom2Id = $roomDao->insert('SMK-AV2-' . $suffix, 2, 'Available');
    $maintRoomId = $roomDao->insert('SMK-MNT-' . $suffix, 2, 'Maintenance');
    $cleanup['rooms'] = [$fullRoomId, $availRoom2Id, $maintRoomId];

    // 2. Assign Room to Student succeeds, occupied_beds increases, full room becomes Occupied
    $allocDao = new AllocationDAO();
    $allocId = $allocDao->assignRoom($stuId, $fullRoomId, $adminId);
    $cleanup['allocations'][] = $allocId;
    $roomAfter = $roomDao->findById($fullRoomId);
    check(
        '2. Assign Room succeeds, occupied_beds=1, full room status=Occupied',
        $allocId > 0 && (int)$roomAfter['occupied_beds'] === 1 && $roomAfter['status'] === 'Occupied'
    );

    // 3. Assigning same student a second active room is rejected
    $secondRejected = false;
    try {
        $allocDao->assignRoom($stuId, $availRoom2Id, $adminId);
    } catch (Throwable $e) {
        $secondRejected = true;
    }
    check('3. Assigning same student a second active room is rejected', $secondRejected);

    // 4. Assigning a full or Maintenance room is rejected (no double-booking)
    $stu2Id = (new StudentDAO())->insert([
        'roll_no' => 'SMK2-' . $suffix, 'name' => 'Smoke Student 2', 'program' => 'BSCS',
        'phone' => '03009998878', 'guardian_name' => 'G2', 'guardian_phone' => '03009998879',
        'address' => 'Chakwal', 'status' => 'Active',
    ]);
    $cleanup['students'][] = $stu2Id;

    $fullRejected = false;
    try {
        $allocDao->assignRoom($stu2Id, $fullRoomId, $adminId);
    } catch (Throwable $e) {
        $fullRejected = true;
    }
    $maintRejected = false;
    try {
        $allocDao->assignRoom($stu2Id, $maintRoomId, $adminId);
    } catch (Throwable $e) {
        $maintRejected = true;
    }
    check('4. Assigning a full or Maintenance room is rejected', $fullRejected && $maintRejected);

    // 5. Partial then full payment updates status Unpaid -> Partial -> Paid; overpayment rejected
    $feeDao = new FeeDAO();
    $payDao = new PaymentDAO();
    $feeId = $feeDao->insert($stuId, 'Smoke Test Fee', 1000.00, date('Y-m-d'));
    $cleanup['fees'][] = $feeId;

    $res1 = $payDao->recordPayment($feeId, 400.00, 'Cash', $adminId);
    $overRejected = false;
    try {
        $payDao->recordPayment($feeId, 700.00, 'Cash', $adminId);
    } catch (Throwable $e) {
        $overRejected = true;
    }
    $res2 = $payDao->recordPayment($feeId, 600.00, 'Online (Sandbox)', $stuUserId);
    $feeFinal = $feeDao->findById($feeId);
    check(
        '5. Partial -> Paid fee transitions work & overpayment is rejected',
        $res1['new_status'] === 'Partial' && $res2['new_status'] === 'Paid' && $overRejected && $feeFinal['status'] === 'Paid'
    );

    // 6. Duplicate attendance for same student & date is rejected
    $attDao = new AttendanceDAO();
    $attDate = '2026-11-26';
    $attId = $attDao->markSingle($stuId, $attDate, 'Present', $adminId);
    $cleanup['attendance'][] = $attId;
    $dupAttRejected = false;
    try {
        $attDao->markSingle($stuId, $attDate, 'Absent', $adminId);
    } catch (Throwable $e) {
        $dupAttRejected = true;
    }
    check('6. Duplicate attendance for same student and date is rejected', $dupAttRejected);

    // 7. Complaint status update creates notification for the student
    $compDao = new ComplaintDAO();
    $notifDao = new NotificationDAO();
    $beforeNotifs = count($notifDao->listForUser($stuUserId));
    $compId = $compDao->create($stuId, 'Facilities', 'Smoke Wi-Fi test', 'Testing observer notification');
    $cleanup['complaints'][] = $compId;
    $compDao->updateStatus($compId, 'Resolved', 'Fixed in smoke test', $adminId);
    $afterNotifs = count($notifDao->listForUser($stuUserId));
    check('7. Complaint status update creates notification for the student', $afterNotifs === $beforeNotifs + 1);

    // 8. Student role is denied access to an admin-only action
    $studentDenied = !Auth::hasRole('student', ['admin']) && !Auth::hasRole('student', ['admin', 'warden']);
    check('8. Student role is denied access to admin-only actions (RBAC)', $studentDenied);
} finally {
    // Clean up test rows in reverse FK order
    foreach ($cleanup['allocations'] as $id) {
        $db->prepare('DELETE FROM room_allocations WHERE id = ?')->execute([$id]);
    }
    foreach ($cleanup['rooms'] as $id) {
        $db->prepare('DELETE FROM rooms WHERE id = ?')->execute([$id]);
    }
    foreach ($cleanup['fees'] as $id) {
        $db->prepare('DELETE FROM fees WHERE id = ?')->execute([$id]);
    }
    foreach ($cleanup['attendance'] as $id) {
        $db->prepare('DELETE FROM attendance WHERE id = ?')->execute([$id]);
    }
    foreach ($cleanup['complaints'] as $id) {
        $db->prepare('DELETE FROM complaints WHERE id = ?')->execute([$id]);
    }
    foreach ($cleanup['students'] as $id) {
        $db->prepare('DELETE FROM students WHERE id = ?')->execute([$id]);
    }
    foreach ($cleanup['users'] as $id) {
        $db->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
    }
}

echo PHP_EOL . "Summary: {$passed} passed, {$failed} failed." . PHP_EOL;
exit($failed > 0 ? 1 : 0);
