<div class="page-header">
  <h1>Submit Complaint</h1>
  <a href="<?= e(url('complaint/index')) ?>" class="btn btn-outline">My Complaints</a>
</div>

<div class="card" style="max-width:600px;">
  <form method="post" action="<?= e(url('complaint/create')) ?>" data-validate>
    <?= Csrf::field() ?>
    <div class="form-group">
      <label>Category *</label>
      <select name="category" class="form-control">
        <?php foreach (['Hostel Services', 'Room', 'Facilities', 'Other'] as $cat): ?>
          <option value="<?= e($cat) ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Subject *</label>
      <input type="text" name="subject" class="form-control" value="<?= e($old['subject']) ?>" required>
      <?php if (!empty($errors['subject'])): ?><div class="field-error"><?= e($errors['subject']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label>Description *</label>
      <textarea name="description" rows="4" class="form-control" required><?= e($old['description']) ?></textarea>
      <?php if (!empty($errors['description'])): ?><div class="field-error"><?= e($errors['description']) ?></div><?php endif; ?>
    </div>
    <button type="submit" class="btn">Submit Complaint</button>
  </form>
</div>
