<div class="page-header">
  <h1><?= e($pageTitle) ?></h1>
  <?php if ($role === 'student'): ?>
    <a href="<?= e(url('complaint/create')) ?>" class="btn">+ Submit Complaint</a>
  <?php endif; ?>
</div>

<div class="card">
  <div class="inline-form">
    <strong>Filter:</strong>
    <a href="<?= e(url('complaint/index')) ?>" class="btn btn-sm <?= $status === '' ? '' : 'btn-outline' ?>">All</a>
    <a href="<?= e(url('complaint/index', ['status' => 'Pending'])) ?>" class="btn btn-sm <?= $status === 'Pending' ? '' : 'btn-outline' ?>">Pending</a>
    <a href="<?= e(url('complaint/index', ['status' => 'In Progress'])) ?>" class="btn btn-sm <?= $status === 'In Progress' ? '' : 'btn-outline' ?>">In Progress</a>
    <a href="<?= e(url('complaint/index', ['status' => 'Resolved'])) ?>" class="btn btn-sm <?= $status === 'Resolved' ? '' : 'btn-outline' ?>">Resolved</a>
  </div>
</div>

<div class="card">
  <div class="table-toolbar">
    <h2 style="margin:0;">Complaints List</h2>
    <input type="search" class="form-control table-search js-table-search" placeholder="Filter complaints...">
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>#</th><?php if ($role !== 'student'): ?><th>Student</th><?php endif; ?><th>Category</th><th>Subject</th><th>Status</th><th>Submitted</th><th>Action</th></tr></thead>
      <tbody>
      <?php if (!$complaints): ?>
        <?= empty_state('No complaints found.', $role !== 'student' ? 7 : 6) ?>
      <?php else: foreach ($complaints as $c): ?>
        <tr>
          <td>#<?= (int)$c['id'] ?></td>
          <?php if ($role !== 'student'): ?>
            <td><?= e($c['roll_no'] . ' - ' . $c['student_name']) ?></td>
          <?php endif; ?>
          <td><?= e($c['category']) ?></td>
          <td><?= e($c['subject']) ?></td>
          <td><?= status_badge($c['status']) ?></td>
          <td><?= e($c['created_at']) ?></td>
          <td>
            <div class="action-group">
              <a href="<?= e(url('complaint/view', ['id' => $c['id']])) ?>" class="btn-icon" title="Details"><?= svg_icon('view', 15) ?></a>
              <?php if ($role === 'admin' || ($role === 'student' && $c['status'] === 'Pending')): ?>
                <form method="post" action="<?= e(url('complaint/delete')) ?>" class="js-confirm-delete" data-message="Delete complaint #<?= (int)$c['id'] ?>?" style="margin:0;">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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
