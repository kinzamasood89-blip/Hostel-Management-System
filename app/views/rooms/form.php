<div class="page-header">
  <h1><?= e($pageTitle) ?></h1>
  <a href="<?= e(url('room/index')) ?>" class="btn btn-outline">Back to Rooms</a>
</div>

<div class="card" style="max-width:540px;">
  <form method="post" action="<?= e($mode === 'create' ? url('room/create') : url('room/edit', ['id' => $old['id']])) ?>" data-validate>
    <?= Csrf::field() ?>
    <div class="form-group">
      <label>Room Number *</label>
      <input type="text" name="room_no" class="form-control" value="<?= e($old['room_no']) ?>" required>
      <?php if (!empty($errors['room_no'])): ?><div class="field-error"><?= e($errors['room_no']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label>Bed Capacity *</label>
      <input type="number" name="capacity" min="1" max="12" class="form-control" value="<?= e($old['capacity']) ?>" required>
      <?php if (!empty($errors['capacity'])): ?><div class="field-error"><?= e($errors['capacity']) ?></div><?php endif; ?>
    </div>
    <?php if ($mode === 'edit'): ?>
      <div class="form-group">
        <label>Occupied Beds (read-only)</label>
        <input type="text" class="form-control" value="<?= e($old['occupied_beds']) ?>" readonly>
      </div>
    <?php endif; ?>
    <div class="form-group">
      <label>Status *</label>
      <select name="status" class="form-control">
        <option value="Available" <?= $old['status'] === 'Available' ? 'selected' : '' ?>>Available</option>
        <?php if ($mode === 'edit'): ?>
          <option value="Occupied" <?= $old['status'] === 'Occupied' ? 'selected' : '' ?>>Occupied</option>
        <?php endif; ?>
        <option value="Maintenance" <?= $old['status'] === 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
      </select>
      <?php if (!empty($errors['status'])): ?><div class="field-error"><?= e($errors['status']) ?></div><?php endif; ?>
    </div>
    <button type="submit" class="btn"><?= $mode === 'create' ? 'Create Room' : 'Update Room' ?></button>
  </form>
</div>
