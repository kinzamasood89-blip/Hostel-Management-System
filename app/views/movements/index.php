<div class="page-header">
  <h1>Student Gate Movements (IN / OUT)</h1>
</div>

<div class="card">
  <h2>Log Student Movement</h2>
  <form method="post" action="<?= e(url('movement/log')) ?>" class="form-grid" data-validate>
    <?= Csrf::field() ?>
    <div class="form-group">
      <label>Student *</label>
      <select name="student_id" class="form-control" required>
        <option value="">-- Select Student --</option>
        <?php foreach ($students as $st): ?>
          <option value="<?= (int)$st['id'] ?>"><?= e($st['roll_no'] . ' - ' . $st['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Direction *</label>
      <select name="direction" class="form-control" required>
        <option value="OUT">OUT (Leaving Hostel)</option>
        <option value="IN">IN (Entering Hostel)</option>
      </select>
    </div>
    <div class="form-group">
      <label>Note</label>
      <input type="text" name="note" class="form-control" placeholder="e.g., Market visit / Home">
    </div>
    <div class="form-group" style="display:flex; align-items:flex-end;">
      <button type="submit" class="btn">Record Movement</button>
    </div>
  </form>
</div>

<div class="form-grid">
  <div class="card">
    <h2>Current Student Gate Status</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Roll No</th><th>Student</th><th>State</th><th>Last Logged</th></tr></thead>
        <tbody>
        <?php foreach ($states as $s): ?>
          <tr>
            <td><?= e($s['roll_no']) ?></td>
            <td><?= e($s['name']) ?></td>
            <td><?= status_badge($s['current_state']) ?></td>
            <td><?= e($s['last_logged_at'] ?? 'Default IN') ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <h2>Recent Movements</h2>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Student</th><th>Dir</th><th>Time</th><th>Note</th><th>By</th><th>Action</th></tr></thead>
        <tbody>
        <?php if (!$movements): ?>
          <?= empty_state('No movements logged yet.', 6) ?>
        <?php else: foreach ($movements as $m): ?>
          <tr>
            <td><?= e($m['roll_no'] . ' - ' . $m['student_name']) ?></td>
            <td><?= status_badge($m['direction']) ?></td>
            <td><?= e($m['logged_at']) ?></td>
            <td><?= e($m['note'] ?? '-') ?></td>
            <td><?= e($m['logged_by_name']) ?></td>
            <td>
              <form method="post" action="<?= e(url('movement/delete')) ?>" class="js-confirm-delete" data-message="Delete this movement log entry?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete"><?= svg_icon('trash', 15) ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
