<div class="page-header">
  <h1>Create Student Fee</h1>
  <a href="<?= e(url('fee/index')) ?>" class="btn btn-outline">Back to Fees</a>
</div>

<div class="card" style="max-width:560px;">
  <form method="post" action="<?= e(url('fee/create')) ?>" data-validate>
    <?= Csrf::field() ?>
    <div class="form-group">
      <label>Student *</label>
      <select id="feeStudentSelect" name="student_id" class="form-control" required>
        <option value="">-- Select Student --</option>
        <?php foreach ($students as $st): $sug = $suggestions[(int)$st['id']] ?? DEFAULT_FEE_RATE; ?>
          <option value="<?= (int)$st['id'] ?>" data-suggested="<?= e($sug) ?>" <?= ((string)$old['student_id'] === (string)$st['id']) ? 'selected' : '' ?>>
            <?= e($st['roll_no'] . ' - ' . $st['name']) ?> <?= $st['room_no'] ? '(Room ' . e($st['room_no']) . ')' : '(No Room)' ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($errors['student_id'])): ?><div class="field-error"><?= e($errors['student_id']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label>Fee Title *</label>
      <input type="text" name="fee_title" class="form-control" value="<?= e($old['fee_title']) ?>" required>
      <?php if (!empty($errors['fee_title'])): ?><div class="field-error"><?= e($errors['fee_title']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label>Total Amount (PKR) * <small style="color:var(--muted);">(Suggested by room capacity)</small></label>
      <input id="feeAmountInput" type="number" step="0.01" min="1" name="total_amount" class="form-control" value="<?= e($old['total_amount']) ?>" required>
      <?php if (!empty($errors['total_amount'])): ?><div class="field-error"><?= e($errors['total_amount']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label>Due Date *</label>
      <input type="date" name="due_date" class="form-control" value="<?= e($old['due_date']) ?>" required>
      <?php if (!empty($errors['due_date'])): ?><div class="field-error"><?= e($errors['due_date']) ?></div><?php endif; ?>
    </div>
    <button type="submit" class="btn">Create Fee</button>
  </form>
</div>
