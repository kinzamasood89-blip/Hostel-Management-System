<div class="page-header">
  <h1>Facilities &amp; Maintenance</h1>
</div>

<div class="form-grid">
  <div class="card">
    <h2>Add Facility</h2>
    <form method="post" action="<?= e(url('facility/create')) ?>" data-validate>
      <?= Csrf::field() ?>
      <div class="form-group">
        <label>Facility Name *</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Description</label>
        <input type="text" name="description" class="form-control">
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="Working">Working</option>
          <option value="Under Maintenance">Under Maintenance</option>
          <option value="Out of Order">Out of Order</option>
        </select>
      </div>
      <button type="submit" class="btn">Add Facility</button>
    </form>
  </div>

  <div class="card">
    <h2>Log Maintenance Record</h2>
    <form method="post" action="<?= e(url('facility/addMaintenance')) ?>" data-validate>
      <?= Csrf::field() ?>
      <div class="form-group">
        <label>Facility *</label>
        <select name="facility_id" class="form-control" required>
          <?php foreach ($facilities as $f): ?>
            <option value="<?= (int)$f['id'] ?>"><?= e($f['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Issue *</label>
        <input type="text" name="issue" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Reported Date</label>
        <input type="date" name="reported_on" class="form-control" value="<?= e(date('Y-m-d')) ?>" required>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="Open">Open</option>
          <option value="In Progress">In Progress</option>
          <option value="Done">Done</option>
        </select>
      </div>
      <button type="submit" class="btn">Add Record</button>
    </form>
  </div>
</div>

<div class="card">
  <h2>Hostel Facilities</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Name</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$facilities): ?>
        <?= empty_state('No facilities added yet.', 4) ?>
      <?php else: foreach ($facilities as $f): ?>
        <tr>
          <td><strong><?= e($f['name']) ?></strong></td>
          <td><?= e($f['description']) ?></td>
          <td><?= status_badge($f['status']) ?></td>
          <td>
            <div class="action-group">
              <form method="post" action="<?= e(url('facility/edit')) ?>" class="inline-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                <input type="hidden" name="name" value="<?= e($f['name']) ?>">
                <input type="hidden" name="description" value="<?= e($f['description']) ?>">
                <select name="status" class="form-control" style="max-width:160px;">
                  <?php foreach (['Working', 'Under Maintenance', 'Out of Order'] as $st): ?>
                    <option value="<?= e($st) ?>" <?= $f['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm">Save</button>
              </form>
              <form method="post" action="<?= e(url('facility/delete')) ?>" class="js-confirm-delete" data-message="Delete facility <?= e($f['name']) ?> and all its maintenance records?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete Facility"><?= svg_icon('trash', 15) ?></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>Maintenance Records</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Facility</th><th>Issue</th><th>Reported</th><th>Resolved</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$maintenance): ?>
        <?= empty_state('No maintenance records logged.', 6) ?>
      <?php else: foreach ($maintenance as $m): ?>
        <tr>
          <td><?= e($m['facility_name']) ?></td>
          <td><?= e($m['issue']) ?></td>
          <td><?= e($m['reported_on']) ?></td>
          <td><?= e($m['resolved_on'] ?? '-') ?></td>
          <td><?= status_badge($m['status']) ?></td>
          <td>
            <div class="action-group">
              <form method="post" action="<?= e(url('facility/updateMaintenance')) ?>" class="inline-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <select name="status" class="form-control" style="max-width:140px;">
                  <?php foreach (['Open', 'In Progress', 'Done'] as $st): ?>
                    <option value="<?= e($st) ?>" <?= $m['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm">Update</button>
              </form>
              <form method="post" action="<?= e(url('facility/deleteMaintenance')) ?>" class="js-confirm-delete" data-message="Delete this maintenance record?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete Record"><?= svg_icon('trash', 15) ?></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
