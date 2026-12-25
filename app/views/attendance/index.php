<div class="page-header">
  <h1>Attendance Management</h1>
</div>

<div class="card">
  <h2>Mark / Edit Daily Attendance</h2>
  <form method="get" action="index.php" class="inline-form" style="margin-bottom:12px;">
    <input type="hidden" name="r" value="attendance/index">
    <label><strong>Date:</strong></label>
    <input type="date" name="att_date" class="form-control" style="max-width:180px;" value="<?= e($attDate) ?>">
    <button type="submit" class="btn btn-sm">Load Date</button>
  </form>

  <form method="post" action="<?= e(url('attendance/mark')) ?>">
    <?= Csrf::field() ?>
    <input type="hidden" name="att_date" value="<?= e($attDate) ?>">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Roll No</th><th>Student</th><th>Status (<?= e($attDate) ?>)</th><th>Remarks</th></tr></thead>
        <tbody>
        <?php foreach ($students as $st):
          $cur = $existingForDay[(int)$st['id']]['status'] ?? 'Present';
          $rem = $existingForDay[(int)$st['id']]['remarks'] ?? '';
        ?>
          <tr>
            <td><?= e($st['roll_no']) ?></td>
            <td><?= e($st['name']) ?></td>
            <td>
              <select name="status[<?= (int)$st['id'] ?>]" class="form-control" style="max-width:140px;">
                <option value="Present" <?= $cur === 'Present' ? 'selected' : '' ?>>Present</option>
                <option value="Absent" <?= $cur === 'Absent' ? 'selected' : '' ?>>Absent</option>
                <option value="Leave" <?= $cur === 'Leave' ? 'selected' : '' ?>>Leave</option>
              </select>
            </td>
            <td><input type="text" name="remarks[<?= (int)$st['id'] ?>]" value="<?= e($rem) ?>" class="form-control" placeholder="Optional note"></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div style="margin-top:12px;">
      <button type="submit" class="btn">Save Attendance for <?= e($attDate) ?></button>
    </div>
  </form>
</div>

<div class="card">
  <h2>View Attendance Records</h2>
  <form method="get" action="index.php" class="inline-form" style="margin-bottom:12px;">
    <input type="hidden" name="r" value="attendance/index">
    <input type="hidden" name="att_date" value="<?= e($attDate) ?>">
    <select name="student_id" class="form-control" style="max-width:220px;">
      <option value="0">All Students</option>
      <?php foreach ($students as $st): ?>
        <option value="<?= (int)$st['id'] ?>" <?= $filterStudent === (int)$st['id'] ? 'selected' : '' ?>><?= e($st['roll_no'] . ' - ' . $st['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="date" name="from_date" class="form-control" style="max-width:160px;" value="<?= e($fromDate) ?>">
    <input type="date" name="to_date" class="form-control" style="max-width:160px;" value="<?= e($toDate) ?>">
    <button type="submit" class="btn btn-sm">Filter</button>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Date</th><th>Roll No</th><th>Student</th><th>Status</th><th>Remarks</th><th>Marked By</th><th>Action</th></tr></thead>
      <tbody>
      <?php if (!$records): ?>
        <?= empty_state('No records found for this range.', 7) ?>
      <?php else: foreach ($records as $rec): ?>
        <tr>
          <td><?= e($rec['att_date']) ?></td>
          <td><?= e($rec['roll_no']) ?></td>
          <td><?= e($rec['student_name']) ?></td>
          <td><?= status_badge($rec['status']) ?></td>
          <td><?= e($rec['remarks'] ?? '-') ?></td>
          <td><?= e($rec['marked_by_name']) ?></td>
          <td>
            <form method="post" action="<?= e(url('attendance/delete')) ?>" class="js-confirm-delete" data-message="Delete attendance record for <?= e($rec['student_name']) ?> on <?= e($rec['att_date']) ?>?" style="margin:0;">
              <?= Csrf::field() ?>
              <input type="hidden" name="id" value="<?= (int)$rec['id'] ?>">
              <button type="submit" class="btn-icon btn-icon-danger" title="Delete"><?= svg_icon('trash', 15) ?></button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($meta['pages'] > 1): ?>
  <div class="pagination">
    <?php for ($p = 1; $p <= $meta['pages']; $p++): ?>
      <?php if ($p === $meta['page']): ?>
        <span class="current"><?= $p ?></span>
      <?php else: ?>
        <a href="<?= e(url('attendance/index', ['att_date' => $attDate, 'from_date' => $fromDate, 'to_date' => $toDate, 'student_id' => $filterStudent, 'page' => $p])) ?>"><?= $p ?></a>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>
