<div class="page-header">
  <h1><?= e($pageTitle) ?></h1>
</div>

<div class="card">
  <h2><?= $role === 'student' ? 'Register Expected Visitor' : 'Register / Log Walk-in Visitor' ?></h2>
  <form method="post" action="<?= e(url('visitor/create')) ?>" class="form-grid" data-validate>
    <?= Csrf::field() ?>
    <?php if ($role !== 'student'): ?>
      <div class="form-group">
        <label>Visiting Student *</label>
        <select name="student_id" class="form-control" required>
          <option value="">-- Select Student --</option>
          <?php foreach ($students as $st): ?>
            <option value="<?= (int)$st['id'] ?>"><?= e($st['roll_no'] . ' - ' . $st['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>
    <div class="form-group">
      <label>Visitor Name *</label>
      <input type="text" name="visitor_name" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Visitor Phone *</label>
      <input type="text" name="visitor_phone" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Purpose *</label>
      <input type="text" name="purpose" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Visit Date *</label>
      <input type="date" name="visit_date" class="form-control" value="<?= e(date('Y-m-d')) ?>" required>
    </div>
    <?php if ($role !== 'student'): ?>
      <div class="form-group" style="display:flex; align-items:center; padding-top:22px;">
        <label><input type="checkbox" name="check_in_now" value="1" checked> Check in immediately</label>
      </div>
    <?php endif; ?>
    <div class="form-group" style="display:flex; align-items:flex-end;">
      <button type="submit" class="btn">Save Visitor</button>
    </div>
  </form>
</div>

<div class="card">
  <h2>Visitor Log</h2>
  <form method="get" action="index.php" class="inline-form" style="margin-bottom:12px;">
    <input type="hidden" name="r" value="visitor/index">
    <input type="date" name="visit_date" class="form-control" style="max-width:170px;" value="<?= e($date) ?>">
    <select name="status" class="form-control" style="max-width:170px;">
      <option value="">All Statuses</option>
      <?php foreach (['Expected', 'Checked In', 'Checked Out'] as $st): ?>
        <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-sm">Filter</button>
    <a href="<?= e(url('visitor/index')) ?>" class="btn btn-sm btn-outline">Reset</a>
  </form>

  <div class="table-toolbar">
    <span></span>
    <input type="search" class="form-control table-search js-table-search" placeholder="Filter visitors...">
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Date</th><th>Visitor</th><th>Phone</th><th>Student</th><th>Purpose</th><th>Time In / Out</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$visitors): ?>
        <?= empty_state('No visitor records found.', 8) ?>
      <?php else: foreach ($visitors as $v): ?>
        <tr>
          <td><?= e($v['visit_date']) ?></td>
          <td><?= e($v['visitor_name']) ?></td>
          <td><?= e($v['visitor_phone']) ?></td>
          <td><?= e($v['roll_no'] . ' - ' . $v['student_name']) ?></td>
          <td><?= e($v['purpose']) ?></td>
          <td><?= e($v['time_in'] ?? '-') ?> / <?= e($v['time_out'] ?? '-') ?></td>
          <td><?= status_badge($v['status']) ?></td>
          <td>
            <div class="action-group">
              <?php if ($role !== 'student'): ?>
                <?php if ($v['status'] === 'Expected'): ?>
                  <form method="post" action="<?= e(url('visitor/checkIn')) ?>" style="margin:0;">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-success">Check In</button>
                  </form>
                <?php elseif ($v['status'] === 'Checked In'): ?>
                  <form method="post" action="<?= e(url('visitor/checkOut')) ?>" style="margin:0;">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-accent">Check Out</button>
                  </form>
                <?php endif; ?>
              <?php endif; ?>
              <?php if ($role !== 'student' || $v['status'] === 'Expected'): ?>
                <form method="post" action="<?= e(url('visitor/delete')) ?>" class="js-confirm-delete" data-message="Delete visitor record for <?= e($v['visitor_name']) ?>?" style="margin:0;">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                  <button type="submit" class="btn-icon btn-icon-danger" title="Delete"><?= svg_icon('trash', 15) ?></button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
