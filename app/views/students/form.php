<div class="page-header">
  <h1><?= e($pageTitle) ?></h1>
  <a href="<?= e(url('student/index')) ?>" class="btn btn-outline">Back to Students</a>
</div>

<div class="card">
  <form method="post" action="<?= e($mode === 'create' ? url('student/create') : url('student/edit', ['id' => $old['id']])) ?>" data-validate>
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Roll Number *</label>
        <input type="text" name="roll_no" class="form-control" value="<?= e($old['roll_no']) ?>" required>
        <?php if (!empty($errors['roll_no'])): ?><div class="field-error"><?= e($errors['roll_no']) ?></div><?php endif; ?>
      </div>
      <div class="form-group">
        <label>Full Name *</label>
        <input type="text" name="name" class="form-control" value="<?= e($old['name']) ?>" required>
        <?php if (!empty($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>
      </div>
      <div class="form-group">
        <label>Program *</label>
        <input type="text" name="program" class="form-control" value="<?= e($old['program']) ?>" required>
        <?php if (!empty($errors['program'])): ?><div class="field-error"><?= e($errors['program']) ?></div><?php endif; ?>
      </div>
      <div class="form-group">
        <label>Phone *</label>
        <input type="text" name="phone" class="form-control" value="<?= e($old['phone']) ?>" required>
        <?php if (!empty($errors['phone'])): ?><div class="field-error"><?= e($errors['phone']) ?></div><?php endif; ?>
      </div>
      <div class="form-group">
        <label>Guardian Name *</label>
        <input type="text" name="guardian_name" class="form-control" value="<?= e($old['guardian_name']) ?>" required>
        <?php if (!empty($errors['guardian_name'])): ?><div class="field-error"><?= e($errors['guardian_name']) ?></div><?php endif; ?>
      </div>
      <div class="form-group">
        <label>Guardian Phone *</label>
        <input type="text" name="guardian_phone" class="form-control" value="<?= e($old['guardian_phone']) ?>" required>
        <?php if (!empty($errors['guardian_phone'])): ?><div class="field-error"><?= e($errors['guardian_phone']) ?></div><?php endif; ?>
      </div>
    </div>

    <div class="form-group">
      <label>Home Address *</label>
      <input type="text" name="address" class="form-control" value="<?= e($old['address']) ?>" required>
      <?php if (!empty($errors['address'])): ?><div class="field-error"><?= e($errors['address']) ?></div><?php endif; ?>
    </div>

    <?php if ($mode === 'edit'): ?>
      <div class="form-group" style="max-width:220px;">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="Active" <?= $old['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
          <option value="Inactive" <?= $old['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>
    <?php else: ?>
      <div class="form-group">
        <label><input type="checkbox" id="createLoginCb" name="create_login" value="1" <?= $old['create_login'] === '1' ? 'checked' : '' ?>> Create student portal login account</label>
      </div>
      <div id="studentLoginFields" class="form-grid" style="display:none;">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" value="<?= e($old['username']) ?>">
          <?php if (!empty($errors['username'])): ?><div class="field-error"><?= e($errors['username']) ?></div><?php endif; ?>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?= e($old['email']) ?>">
          <?php if (!empty($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>
        <div class="form-group">
          <label>Password (min 6 chars)</label>
          <input type="password" name="password" class="form-control">
          <?php if (!empty($errors['password'])): ?><div class="field-error"><?= e($errors['password']) ?></div><?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <button type="submit" class="btn"><?= $mode === 'create' ? 'Save Student' : 'Update Student' ?></button>
  </form>
</div>
