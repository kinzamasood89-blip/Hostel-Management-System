<?php
$user = Auth::user();
$role = $user['role'] ?? '';
$currentRoute = trim((string)($_GET['r'] ?? 'dashboard/index'));
$unreadCount = $user ? (new NotificationDAO())->countUnread((int)$user['id']) : 0;
$flashes = Flash::getAll();

$initials = 'U';
if ($user && !empty($user['full_name'])) {
    $parts = preg_split('/\s+/', trim((string)$user['full_name']));
    $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
}

$navGroups = [];
if ($role === 'admin') {
    $navGroups = [
        'Overview' => [
            ['Dashboard', 'dashboard/index', 'dashboard'],
        ],
        'Hostel Operations' => [
            ['Student Records', 'student/index', 'students'],
            ['Room Management', 'room/index', 'rooms'],
            ['Room Allocation', 'allocation/index', 'allocation'],
            ['Attendance', 'attendance/index', 'attendance'],
            ['Complaints', 'complaint/index', 'complaints'],
        ],
        'Security & Facilities' => [
            ['Visitors', 'visitor/index', 'visitors'],
            ['Student Movements', 'movement/index', 'movements'],
            ['Facilities & Maint.', 'facility/index', 'facilities'],
        ],
        'Administration' => [
            ['Reports', 'report/index', 'reports'],
            ['User Accounts', 'user/index', 'users'],
            ['Backup & Recovery', 'backup/index', 'backup'],
            ['Help Guide', 'auth/help', 'help'],
        ],
    ];
} elseif ($role === 'warden') {
    $navGroups = [
        'Overview' => [['Dashboard', 'dashboard/index', 'dashboard']],
        'Operations' => [
            ['Students', 'student/index', 'students'],
            ['Rooms', 'room/index', 'rooms'],
            ['Room Allocation', 'allocation/index', 'allocation'],
            ['Attendance', 'attendance/index', 'attendance'],
            ['Complaints', 'complaint/index', 'complaints'],
            ['Facilities & Maint.', 'facility/index', 'facilities'],
        ],
        'Support' => [['Help Guide', 'auth/help', 'help']],
    ];
} elseif ($role === 'accounts') {
    $navGroups = [
        'Overview' => [['Dashboard', 'dashboard/index', 'dashboard']],
        'Fee Office' => [
            ['Students', 'student/index', 'students'],
            ['Fee Records', 'fee/index', 'fees'],
            ['Create Fee', 'fee/create', 'fees'],
            ['Pending Dues', 'fee/dues', 'fees'],
        ],
        'Support' => [['Help Guide', 'auth/help', 'help']],
    ];
} elseif ($role === 'security') {
    $navGroups = [
        'Overview' => [['Dashboard', 'dashboard/index', 'dashboard']],
        'Gate Desk' => [
            ['Visitor Entry / Exit', 'visitor/index', 'visitors'],
            ['Student IN / OUT', 'movement/index', 'movements'],
        ],
        'Support' => [['Help Guide', 'auth/help', 'help']],
    ];
} elseif ($role === 'student') {
    $navGroups = [
        'Overview' => [['Dashboard', 'dashboard/index', 'dashboard']],
        'Resident Portal' => [
            ['My Room', 'allocation/myRoom', 'rooms'],
            ['My Fees & Pay', 'fee/myFees', 'fees'],
            ['My Attendance', 'attendance/myAttendance', 'attendance'],
            ['My Complaints', 'complaint/index', 'complaints'],
            ['Register Visitor', 'visitor/index', 'visitors'],
            ['Notifications', 'notification/index', 'bell'],
        ],
        'Support' => [['Help Guide', 'auth/help', 'help']],
    ];
}
$favicon = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%231e3a5f'/%3E%3Cpath d='M6 15l10-8 10 8v11h-7v-7h-6v7H6z' fill='%23f0a500'/%3E%3C/svg%3E";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(($pageTitle ?? APP_NAME) . ' - ' . APP_NAME) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e($favicon) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<?php if ($user): ?>
<div id="sidebarOverlay" class="sidebar-overlay"></div>
<aside id="sidebar" class="sidebar">
  <div class="sidebar-brand">
    <span class="sidebar-logo"><?= svg_icon('rooms', 19) ?></span>
    <div class="sidebar-brand-text">
      <strong>Hostel Portal</strong>
      <span><?= e(APP_SUBTITLE) ?></span>
    </div>
  </div>
  <?php foreach ($navGroups as $section => $items): ?>
    <div class="sidebar-section"><?= e($section) ?></div>
    <?php foreach ($items as [$label, $route, $icon]): ?>
      <?php
        $isActive = str_starts_with($currentRoute, explode('/', $route)[0] . '/') && ($currentRoute === $route || !in_array($route, ['fee/create', 'fee/dues'], true));
        if ($route === 'fee/create' || $route === 'fee/dues') {
            $isActive = ($currentRoute === $route);
        }
      ?>
      <a href="<?= e(url($route)) ?>" class="nav-link <?= $isActive ? 'active' : '' ?>">
        <?= svg_icon($icon, 16) ?>
        <span><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>
  <?php endforeach; ?>
</aside>
<?php endif; ?>

<div class="app-shell" <?= !$user ? 'style="margin-left:0;"' : '' ?>>
  <header class="topbar">
    <div class="topbar-left">
      <?php if ($user): ?>
        <button type="button" id="menuToggle" class="menu-toggle" aria-label="Toggle menu">&#9776;</button>
      <?php endif; ?>
      <span class="topbar-title"><?= e($pageTitle ?? APP_NAME) ?></span>
    </div>
    <?php if ($user): ?>
    <div class="topbar-right">
      <a href="<?= e(url('notification/index')) ?>" class="bell-link" title="Notifications">
        <?= svg_icon('bell', 16) ?>
        <span class="bell-count"><?= $unreadCount ?></span>
      </a>
      <div class="user-profile-pill">
        <span class="avatar-circle"><?= e($initials) ?></span>
        <div class="user-meta">
          <strong><?= e($user['full_name']) ?></strong>
          <span class="role-badge role-<?= e($role) ?>"><?= e($role) ?></span>
        </div>
      </div>
      <form method="post" action="<?= e(url('auth/logout')) ?>" style="margin:0;">
        <?= Csrf::field() ?>
        <button type="submit" class="btn btn-sm btn-accent" title="Logout"><?= svg_icon('logout', 14) ?> Logout</button>
      </form>
    </div>
    <?php endif; ?>
  </header>

  <?php if ($flashes): ?>
  <div class="toast-container" aria-live="polite">
    <?php foreach ($flashes as $f): ?>
      <div class="toast toast-<?= e($f['type'] === 'error' ? 'error' : ($f['type'] === 'info' ? 'info' : 'success')) ?>">
        <span><?= e($f['message']) ?></span>
        <button type="button" class="toast-close" aria-label="Close">&times;</button>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <main class="main-content">
