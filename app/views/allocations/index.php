<div class="page-header">
  <h1>Room Allocation (UC-01)</h1>
  <a href="<?= e(url('room/index')) ?>" class="btn btn-outline">View All Rooms</a>
</div>

<div class="card">
  <h2>Assign Room to Student</h2>
  <?php if (!$availableRooms): ?>
    <div class="alert alert-error">No rooms are available.</div>
  <?php else: ?>
    <div class="inline-form" style="margin-bottom:12px;">
      <span><strong>Suggest Room Strategy:</strong></span>
      <a href="<?= e(url('allocation/index', ['strategy' => 'least'])) ?>" class="btn btn-sm <?= $strategyName === 'least' ? '' : 'btn-outline' ?>">Least Occupied</a>
      <a href="<?= e(url('allocation/index', ['strategy' => 'first'])) ?>" class="btn btn-sm <?= $strategyName === 'first' ? '' : 'btn-outline' ?>">First Available</a>
      <?php if ($suggestedRoom): ?>
        <span class="badge badge-info">Suggested: Room <?= e($suggestedRoom['room_no']) ?> (<?= (int)$suggestedRoom['occupied_beds'] ?>/<?= (int)$suggestedRoom['capacity'] ?> beds)</span>
      <?php endif; ?>
    </div>

    <form method="post" action="<?= e(url('allocation/assign')) ?>" class="form-grid" data-validate>
      <?= Csrf::field() ?>
      <div class="form-group">
        <label>Available Room *</label>
        <select name="room_id" class="form-control" required>
          <option value="">-- Select Room --</option>
          <?php foreach ($availableRooms as $r): ?>
            <option value="<?= (int)$r['id'] ?>" <?= ($suggestedRoom && (int)$suggestedRoom['id'] === (int)$r['id']) ? 'selected' : '' ?>>
              Room <?= e($r['room_no']) ?> (<?= (int)$r['occupied_beds'] ?>/<?= (int)$r['capacity'] ?> beds)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Active Unallocated Student *</label>
        <select name="student_id" class="form-control" required>
          <option value="">-- Select Student --</option>
          <?php foreach ($eligibleStudents as $s): ?>
            <option value="<?= (int)$s['id'] ?>"><?= e($s['roll_no'] . ' - ' . $s['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="display:flex; align-items:flex-end;">
        <button type="submit" class="btn">Assign Room</button>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php if ($pendingApps): ?>
<div class="card">
  <h2>Pending Room Applications</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Student</th><th>Preferred Room</th><th>Remarks</th><th>Applied At</th><th>Process</th></tr></thead>
      <tbody>
      <?php foreach ($pendingApps as $a): ?>
        <tr>
          <td><?= e($a['roll_no'] . ' - ' . $a['student_name']) ?></td>
          <td><?= $a['preferred_room_no'] ? e($a['preferred_room_no']) : 'Any Available' ?></td>
          <td><?= e($a['remarks'] ?? '') ?></td>
          <td><?= e($a['created_at']) ?></td>
          <td>
            <div class="action-group">
              <form method="post" action="<?= e(url('allocation/processApplication')) ?>" class="inline-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="application_id" value="<?= (int)$a['id'] ?>">
                <select name="room_id" class="form-control" style="max-width:160px;">
                  <option value="">Preferred / Choose</option>
                  <?php foreach ($availableRooms as $r): ?>
                    <option value="<?= (int)$r['id'] ?>" <?= ((int)$a['preferred_room_id'] === (int)$r['id']) ? 'selected' : '' ?>>
                      <?= e($r['room_no']) ?> (<?= (int)$r['occupied_beds'] ?>/<?= (int)$r['capacity'] ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
                <input type="text" name="remarks" class="form-control" style="max-width:140px;" placeholder="Remarks">
                <button type="submit" name="decision" value="Approve" class="btn btn-sm btn-success">Approve</button>
                <button type="submit" name="decision" value="Reject" class="btn btn-sm btn-secondary">Reject</button>
              </form>
              <form method="post" action="<?= e(url('allocation/deleteApplication')) ?>" class="js-confirm-delete" data-message="Delete this room application?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="application_id" value="<?= (int)$a['id'] ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete Application"><?= svg_icon('trash', 15) ?></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <h2>Active Allocations</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Student</th><th>Room</th><th>Allocated By</th><th>Allocated At</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php if (!$allocations): ?>
        <tr><td colspan="6">No active allocations.</td></tr>
      <?php else: foreach ($allocations as $al): ?>
        <tr>
          <td><?= e($al['roll_no'] . ' - ' . $al['student_name']) ?></td>
          <td><strong><?= e($al['room_no']) ?></strong></td>
          <td><?= e($al['allocated_by_name']) ?></td>
          <td><?= e($al['allocated_at']) ?></td>
          <td><?= status_badge($al['status']) ?></td>
          <td>
            <form method="post" action="<?= e(url('allocation/vacate')) ?>" data-confirm="Vacate this student from Room <?= e($al['room_no']) ?>?" style="margin:0;">
              <?= Csrf::field() ?>
              <input type="hidden" name="allocation_id" value="<?= (int)$al['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Vacate</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
