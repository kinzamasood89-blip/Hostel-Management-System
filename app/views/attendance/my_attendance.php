<div class="page-header">
  <h1>My Attendance</h1>
</div>

<div class="grid-cards">
  <div class="stat-card success"><div class="stat-label">Present %</div><div class="stat-value"><?= e($summary['percentage']) ?>%</div></div>
  <div class="stat-card"><div class="stat-label">Present Days</div><div class="stat-value"><?= (int)$summary['present'] ?></div></div>
  <div class="stat-card danger"><div class="stat-label">Absent Days</div><div class="stat-value"><?= (int)$summary['absent'] ?></div></div>
  <div class="stat-card accent"><div class="stat-label">Leave Days</div><div class="stat-value"><?= (int)$summary['leave'] ?></div></div>
</div>

<div class="card">
  <h2>Daily Attendance Log</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Date</th><th>Status</th><th>Remarks</th><th>Marked By</th></tr></thead>
      <tbody>
      <?php if (!$records): ?>
        <tr><td colspan="4">No attendance records yet.</td></tr>
      <?php else: foreach ($records as $r): ?>
        <tr>
          <td><?= e($r['att_date']) ?></td>
          <td><?= status_badge($r['status']) ?></td>
          <td><?= e($r['remarks'] ?? '-') ?></td>
          <td><?= e($r['marked_by_name']) ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
