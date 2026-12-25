<div class="page-header">
  <h1>Complaint #<?= (int)$complaint['id'] ?></h1>
  <a href="<?= e(url('complaint/index')) ?>" class="btn btn-outline">Back to List</a>
</div>

<div class="card">
  <div class="form-grid">
    <div><strong>Student:</strong> <?= e($complaint['roll_no'] . ' - ' . $complaint['student_name']) ?></div>
    <div><strong>Category:</strong> <?= e($complaint['category']) ?></div>
    <div><strong>Status:</strong> <?= status_badge($complaint['status']) ?></div>
    <div><strong>Submitted:</strong> <?= e($complaint['created_at']) ?></div>
  </div>
  <hr style="border:none; border-top:1px solid var(--border); margin:12px 0;">
  <p><strong>Subject:</strong> <?= e($complaint['subject']) ?></p>
  <p><strong>Description:</strong><br><?= nl2br(e($complaint['description'])) ?></p>
  <p><strong>Staff Remarks:</strong> <?= e($complaint['remarks'] ?: 'None yet') ?></p>
</div>

<?php if ($role !== 'student'): ?>
<div class="card" style="max-width:560px;">
  <h2>Update Status</h2>
  <form method="post" action="<?= e(url('complaint/updateStatus')) ?>">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int)$complaint['id'] ?>">
    <div class="form-group">
      <label>Status</label>
      <select name="status" class="form-control">
        <?php foreach (['Pending', 'In Progress', 'Resolved'] as $st): ?>
          <option value="<?= e($st) ?>" <?= $complaint['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Remarks</label>
      <textarea name="remarks" rows="3" class="form-control"><?= e($complaint['remarks'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn">Update &amp; Notify Student</button>
  </form>
</div>
<?php endif; ?>
