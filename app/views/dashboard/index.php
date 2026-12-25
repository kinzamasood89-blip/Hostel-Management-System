<div class="page-header">
  <div>
    <h1><?= e($pageTitle) ?></h1>
    <p class="page-subtitle">Real-time overview of hostel operations and status</p>
  </div>
</div>

<?php if ($role === 'student'): ?>
  <div class="grid-cards">
    <div class="stat-card">
      <div class="stat-icon"><?= svg_icon('rooms', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Assigned Room</div>
        <div class="stat-value"><?= $allocation ? e($allocation['room_no']) : 'None' ?></div>
      </div>
    </div>
    <div class="stat-card success">
      <div class="stat-icon"><?= svg_icon('attendance', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Attendance Rate</div>
        <div class="stat-value" data-count="<?= e($attSummary['percentage']) ?>" data-decimals="1" data-suffix="%"><?= e($attSummary['percentage']) ?>%</div>
      </div>
    </div>
    <div class="stat-card accent">
      <div class="stat-icon"><?= svg_icon('complaints', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Pending Complaints</div>
        <div class="stat-value" data-count="<?= (int)$openComplaints ?>"><?= (int)$openComplaints ?></div>
      </div>
    </div>
  </div>

  <div class="card">
    <h2>Recent Fee Records</h2>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Title</th><th>Total</th><th>Paid</th><th>Status</th><th>Due Date</th></tr></thead>
        <tbody>
        <?php if (!$recentFees): ?>
          <?= empty_state('No fee records found.', 5) ?>
        <?php else: foreach ($recentFees as $f): ?>
          <tr>
            <td><?= e($f['fee_title']) ?></td>
            <td>PKR <?= number_format((float)$f['total_amount'], 2) ?></td>
            <td>PKR <?= number_format((float)$f['amount_paid'], 2) ?></td>
            <td><?= status_badge($f['status']) ?></td>
            <td><?= e($f['due_date']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php else:
  $totalRooms = max(1, (int)$roomCounts['Available'] + (int)$roomCounts['Occupied'] + (int)$roomCounts['Maintenance']);
  $occPct = round(((int)$roomCounts['Occupied'] / $totalRooms) * 100);
?>
  <div class="grid-cards">
    <div class="stat-card success">
      <div class="stat-icon"><?= svg_icon('rooms', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Available Rooms</div>
        <div class="stat-value" data-count="<?= (int)$roomCounts['Available'] ?>"><?= (int)$roomCounts['Available'] ?></div>
      </div>
    </div>
    <div class="stat-card info">
      <div class="stat-icon"><?= svg_icon('allocation', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Occupied Rooms</div>
        <div class="stat-value" data-count="<?= (int)$roomCounts['Occupied'] ?>"><?= (int)$roomCounts['Occupied'] ?></div>
      </div>
    </div>
    <div class="stat-card danger">
      <div class="stat-icon"><?= svg_icon('fees', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Pending Dues</div>
        <div class="stat-value" data-count="<?= (float)$pendingDuesAmount ?>" data-prefix="PKR ">PKR <?= number_format((float)$pendingDuesAmount, 0) ?></div>
        <small><?= (int)$pendingDuesCount ?> unpaid/partial invoices</small>
      </div>
    </div>
    <div class="stat-card accent">
      <div class="stat-icon"><?= svg_icon('complaints', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Open Complaints</div>
        <div class="stat-value" data-count="<?= (int)$openComplaints ?>"><?= (int)$openComplaints ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><?= svg_icon('visitors', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Today's Visitors</div>
        <div class="stat-value" data-count="<?= (int)$todayVisitors ?>"><?= (int)$todayVisitors ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><?= svg_icon('students', 20) ?></div>
      <div class="stat-body">
        <div class="stat-label">Active Students</div>
        <div class="stat-value" data-count="<?= (int)$totalStudents ?>"><?= (int)$totalStudents ?></div>
        <small><?= (int)$pendingApps ?> pending room apps</small>
      </div>
    </div>
  </div>

  <div class="card">
    <h2>Room Capacity Overview (<?= $occPct ?>% Full)</h2>
    <div class="progress-track">
      <div class="progress-fill" style="width: <?= $occPct ?>%;"></div>
    </div>
    <div class="chip-row">
      <span class="chip"><?= status_badge('Available') ?> <?= (int)$roomCounts['Available'] ?> rooms</span>
      <span class="chip"><?= status_badge('Occupied') ?> <?= (int)$roomCounts['Occupied'] ?> rooms</span>
      <span class="chip"><?= status_badge('Maintenance') ?> <?= (int)$roomCounts['Maintenance'] ?> rooms</span>
    </div>
  </div>

  <div class="card">
    <h2>Quick Actions</h2>
    <div class="inline-form">
      <?php if ($role === 'admin'): ?>
        <a class="btn" href="<?= e(url('student/create')) ?>">+ Add Student</a>
        <a class="btn" href="<?= e(url('room/create')) ?>">+ Add Room</a>
        <a class="btn btn-accent" href="<?= e(url('allocation/index')) ?>">Assign Room</a>
        <a class="btn btn-outline" href="<?= e(url('report/index')) ?>">Generate Reports</a>
      <?php elseif ($role === 'warden'): ?>
        <a class="btn" href="<?= e(url('allocation/index')) ?>">Assign Room</a>
        <a class="btn" href="<?= e(url('attendance/index')) ?>">Mark Attendance</a>
        <a class="btn btn-outline" href="<?= e(url('complaint/index')) ?>">Manage Complaints</a>
      <?php elseif ($role === 'accounts'): ?>
        <a class="btn" href="<?= e(url('fee/create')) ?>">+ Create Fee</a>
        <a class="btn btn-accent" href="<?= e(url('fee/dues')) ?>">Pending Dues</a>
      <?php elseif ($role === 'security'): ?>
        <a class="btn" href="<?= e(url('visitor/index')) ?>">Visitor Gate Log</a>
        <a class="btn btn-accent" href="<?= e(url('movement/index')) ?>">Student IN/OUT</a>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
