<div class="page-header">
  <h1><?= e($pageTitle) ?></h1>
  <a href="<?= e(url('student/index')) ?>" class="btn btn-outline">Back to Students</a>
</div>

<div class="card">
  <h2>Profile Details</h2>
  <div class="form-grid">
    <div><strong>Roll No:</strong> <?= e($student['roll_no']) ?></div>
    <div><strong>Name:</strong> <?= e($student['name']) ?></div>
    <div><strong>Program:</strong> <?= e($student['program']) ?></div>
    <div><strong>Phone:</strong> <?= e($student['phone']) ?></div>
    <div><strong>Guardian:</strong> <?= e($student['guardian_name']) ?> (<?= e($student['guardian_phone']) ?>)</div>
    <div><strong>Address:</strong> <?= e($student['address']) ?></div>
    <div><strong>Room:</strong> <?= $student['room_no'] ? e($student['room_no']) : 'Not allocated' ?></div>
    <div><strong>Status:</strong> <?= status_badge($student['status']) ?></div>
    <div><strong>Portal Account:</strong> <?= $student['username'] ? e($student['username'] . ' (' . $student['email'] . ')') : 'None' ?></div>
    <div><strong>Attendance:</strong> <?= e($attSummary['present']) ?>/<?= e($attSummary['total']) ?> days (<?= e($attSummary['percentage']) ?>%)</div>
  </div>
</div>

<div class="card">
  <h2>Fee History</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Title</th><th>Total</th><th>Paid</th><th>Status</th><th>Due Date</th></tr></thead>
      <tbody>
      <?php if (!$fees): ?>
        <tr><td colspan="5">No fee records.</td></tr>
      <?php else: foreach ($fees as $f): ?>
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
