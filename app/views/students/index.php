<div class="page-header">
  <h1>Student Records</h1>
  <?php if (Auth::role() === 'admin'): ?>
    <a href="<?= e(url('student/create')) ?>" class="btn">+ Add Student</a>
  <?php endif; ?>
</div>

<div class="card">
  <form method="get" action="index.php" class="inline-form">
    <input type="hidden" name="r" value="student/index">
    <input type="text" name="q" class="form-control" style="max-width:260px;" placeholder="Search roll no, name, program..." value="<?= e($search) ?>">
    <select name="status" class="form-control" style="max-width:160px;">
      <option value="">All Statuses</option>
      <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active</option>
      <option value="Inactive" <?= $status === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
    </select>
    <button type="submit" class="btn">Search</button>
    <a href="<?= e(url('student/index')) ?>" class="btn btn-outline">Reset</a>
  </form>
</div>

<div class="card">
  <div class="table-toolbar">
    <h2 style="margin:0;">Students List</h2>
    <input type="search" class="form-control table-search js-table-search" placeholder="Filter visible rows...">
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Roll No</th><th>Name</th><th>Program</th><th>Phone</th><th>Room</th><th>Login</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$students): ?>
        <?= empty_state('No student records found.', 8) ?>
      <?php else: foreach ($students as $s): ?>
        <tr>
          <td><strong><?= e($s['roll_no']) ?></strong></td>
          <td><?= e($s['name']) ?></td>
          <td><?= e($s['program']) ?></td>
          <td><?= e($s['phone']) ?></td>
          <td><?= $s['room_no'] ? e($s['room_no']) : '<span class="badge badge-muted">None</span>' ?></td>
          <td><?= $s['username'] ? e($s['username']) : '-' ?></td>
          <td><?= status_badge($s['status']) ?></td>
          <td>
            <div class="action-group">
              <a href="<?= e(url('student/view', ['id' => $s['id']])) ?>" class="btn-icon" title="View"><?= svg_icon('view', 15) ?></a>
              <?php if (Auth::role() === 'admin'): ?>
                <a href="<?= e(url('student/edit', ['id' => $s['id']])) ?>" class="btn-icon btn-icon-edit" title="Edit"><?= svg_icon('edit', 15) ?></a>
                <form method="post" action="<?= e(url('student/toggleStatus')) ?>" data-confirm="Change student active status?" style="margin:0;">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                  <button type="submit" class="btn btn-sm <?= $s['status'] === 'Active' ? 'btn-secondary' : 'btn-success' ?>">
                    <?= $s['status'] === 'Active' ? 'Deactivate' : 'Activate' ?>
                  </button>
                </form>
                <form method="post" action="<?= e(url('student/delete')) ?>" class="js-confirm-delete" data-message="Delete student <?= e($s['name']) ?> and all their records? This cannot be undone." style="margin:0;">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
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

  <?php if ($meta['pages'] > 1): ?>
  <div class="pagination">
    <?php for ($p = 1; $p <= $meta['pages']; $p++): ?>
      <?php if ($p === $meta['page']): ?>
        <span class="current"><?= $p ?></span>
      <?php else: ?>
        <a href="<?= e(url('student/index', ['q' => $search, 'status' => $status, 'page' => $p])) ?>"><?= $p ?></a>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>
