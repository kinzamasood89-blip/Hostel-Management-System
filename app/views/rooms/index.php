<div class="page-header">
  <h1>Room Management</h1>
  <div class="inline-form">
    <a href="<?= e(url('allocation/index')) ?>" class="btn btn-accent">Assign Room to Student</a>
    <?php if (Auth::role() === 'admin'): ?>
      <a href="<?= e(url('room/create')) ?>" class="btn">+ Add Room</a>
    <?php endif; ?>
  </div>
</div>

<div class="grid-cards">
  <div class="stat-card success"><div class="stat-label">Available Rooms</div><div class="stat-value"><?= (int)$counts['Available'] ?></div></div>
  <div class="stat-card danger"><div class="stat-label">Occupied Rooms</div><div class="stat-value"><?= (int)$counts['Occupied'] ?></div></div>
  <div class="stat-card accent"><div class="stat-label">Maintenance</div><div class="stat-value"><?= (int)$counts['Maintenance'] ?></div></div>
</div>

<div class="card">
  <div class="inline-form">
    <strong>Filter:</strong>
    <a href="<?= e(url('room/index')) ?>" class="btn btn-sm <?= $status === '' ? '' : 'btn-outline' ?>">All</a>
    <a href="<?= e(url('room/index', ['status' => 'Available'])) ?>" class="btn btn-sm <?= $status === 'Available' ? '' : 'btn-outline' ?>">Available</a>
    <a href="<?= e(url('room/index', ['status' => 'Occupied'])) ?>" class="btn btn-sm <?= $status === 'Occupied' ? '' : 'btn-outline' ?>">Occupied</a>
    <a href="<?= e(url('room/index', ['status' => 'Maintenance'])) ?>" class="btn btn-sm <?= $status === 'Maintenance' ? '' : 'btn-outline' ?>">Maintenance</a>
  </div>
</div>

<div class="card">
  <div class="table-toolbar">
    <h2 style="margin:0;">Rooms Directory</h2>
    <input type="search" class="form-control table-search js-table-search" placeholder="Filter rooms...">
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Room No</th><th>Occupancy</th><th>Free Beds</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$rooms): ?>
        <?= empty_state('No rooms match this filter.', 5) ?>
      <?php else: foreach ($rooms as $r): ?>
        <tr>
          <td><strong><?= e($r['room_no']) ?></strong></td>
          <td><?= (int)$r['occupied_beds'] ?> / <?= (int)$r['capacity'] ?> beds</td>
          <td><?= max(0, (int)$r['capacity'] - (int)$r['occupied_beds']) ?></td>
          <td><?= status_badge($r['status']) ?></td>
          <td>
            <?php if (Auth::role() === 'admin'): ?>
              <div class="action-group">
                <a href="<?= e(url('room/edit', ['id' => $r['id']])) ?>" class="btn-icon btn-icon-edit" title="Edit"><?= svg_icon('edit', 15) ?></a>
                <form method="post" action="<?= e(url('room/delete')) ?>" class="js-confirm-delete" data-message="Delete Room <?= e($r['room_no']) ?>? This cannot be undone." style="margin:0;">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button type="submit" class="btn-icon btn-icon-danger" title="Delete"><?= svg_icon('trash', 15) ?></button>
                </form>
              </div>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
