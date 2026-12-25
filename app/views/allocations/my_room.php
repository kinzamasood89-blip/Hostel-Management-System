<div class="page-header">
  <h1>My Room</h1>
</div>

<div class="card">
  <h2>Current Room Assignment</h2>
  <?php if ($allocation): ?>
    <div class="form-grid">
      <div><strong>Room Number:</strong> <?= e($allocation['room_no']) ?></div>
      <div><strong>Capacity:</strong> <?= (int)$allocation['occupied_beds'] ?> / <?= (int)$allocation['capacity'] ?> beds occupied</div>
      <div><strong>Allocated On:</strong> <?= e($allocation['allocated_at']) ?></div>
      <div><strong>Assigned By:</strong> <?= e($allocation['allocated_by_name']) ?></div>
    </div>
  <?php else: ?>
    <div class="alert alert-info">No room allocated yet.</div>
  <?php endif; ?>
</div>

<?php if (!$allocation): ?>
<div class="card">
  <h2>Apply for Room Allocation</h2>
  <form method="post" action="<?= e(url('allocation/apply')) ?>" class="form-grid">
    <?= Csrf::field() ?>
    <div class="form-group">
      <label>Preferred Available Room (optional)</label>
      <select name="preferred_room_id" class="form-control">
        <option value="">-- Any Available Room --</option>
        <?php foreach ($availableRooms as $r): ?>
          <option value="<?= (int)$r['id'] ?>">Room <?= e($r['room_no']) ?> (<?= (int)$r['occupied_beds'] ?>/<?= (int)$r['capacity'] ?> beds)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Remarks / Notes</label>
      <input type="text" name="remarks" class="form-control" placeholder="e.g., Ground floor preferred">
    </div>
    <div class="form-group" style="display:flex; align-items:flex-end;">
      <button type="submit" class="btn">Submit Application</button>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <h2>My Room Applications</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Preferred Room</th><th>Status</th><th>Remarks</th><th>Submitted</th></tr></thead>
      <tbody>
      <?php if (!$applications): ?>
        <tr><td colspan="4">No applications submitted.</td></tr>
      <?php else: foreach ($applications as $a): ?>
        <tr>
          <td><?= $a['preferred_room_no'] ? e($a['preferred_room_no']) : 'Any' ?></td>
          <td><?= status_badge($a['status']) ?></td>
          <td><?= e($a['remarks'] ?? '-') ?></td>
          <td><?= e($a['created_at']) ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
