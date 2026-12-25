<div class="page-header">
  <h1>Record Fee Payment</h1>
  <a href="<?= e(url('fee/index')) ?>" class="btn btn-outline">Back to Fees</a>
</div>

<div class="card">
  <div class="form-grid">
    <div><strong>Student:</strong> <?= e($fee['roll_no'] . ' - ' . $fee['student_name']) ?></div>
    <div><strong>Fee Title:</strong> <?= e($fee['fee_title']) ?></div>
    <div><strong>Total Amount:</strong> PKR <?= number_format((float)$fee['total_amount'], 2) ?></div>
    <div><strong>Already Paid:</strong> PKR <?= number_format((float)$fee['amount_paid'], 2) ?></div>
    <div><strong>Remaining:</strong> PKR <?= number_format((float)$remaining, 2) ?></div>
    <div><strong>Status:</strong> <?= status_badge($fee['status']) ?></div>
  </div>
</div>

<?php if ($remaining > 0): ?>
<div class="card" style="max-width:520px;">
  <h2>New Payment</h2>
  <form method="post" action="<?= e(url('fee/recordPayment', ['fee_id' => $fee['id']])) ?>" data-validate>
    <?= Csrf::field() ?>
    <input type="hidden" name="fee_id" value="<?= (int)$fee['id'] ?>">
    <div class="form-group">
      <label>Amount (PKR) *</label>
      <input type="number" step="0.01" min="0.01" max="<?= e($remaining) ?>" name="amount" class="form-control" value="<?= e($old['amount']) ?>" required>
      <?php if (!empty($errors['amount'])): ?><div class="field-error"><?= e($errors['amount']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label>Method *</label>
      <select name="method" class="form-control">
        <option value="Cash" <?= $old['method'] === 'Cash' ? 'selected' : '' ?>>Cash</option>
        <option value="Bank Transfer" <?= $old['method'] === 'Bank Transfer' ? 'selected' : '' ?>>Bank Transfer</option>
        <option value="Online (Sandbox)" <?= $old['method'] === 'Online (Sandbox)' ? 'selected' : '' ?>>Online (Sandbox)</option>
      </select>
    </div>
    <div class="form-group">
      <label>Payment Date *</label>
      <input type="date" name="paid_on" class="form-control" value="<?= e($old['paid_on']) ?>" required>
    </div>
    <button type="submit" class="btn">Save Payment &amp; Generate Receipt</button>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <h2>Payment History</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Receipt No</th><th>Amount</th><th>Method</th><th>Paid On</th><th>Received By</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$payments): ?>
        <?= empty_state('No payments recorded yet.', 6) ?>
      <?php else: foreach ($payments as $p): ?>
        <tr>
          <td><strong><?= e($p['receipt_no']) ?></strong></td>
          <td>PKR <?= number_format((float)$p['amount'], 2) ?></td>
          <td><?= e($p['method']) ?></td>
          <td><?= e($p['paid_on']) ?></td>
          <td><?= e($p['received_by_name'] ?? 'Online Sandbox') ?></td>
          <td>
            <div class="action-group">
              <a href="<?= e(url('fee/receipt', ['payment_id' => $p['id']])) ?>" class="btn btn-sm btn-outline">Receipt</a>
              <form method="post" action="<?= e(url('fee/deletePayment')) ?>" class="js-confirm-delete" data-message="Delete payment <?= e($p['receipt_no']) ?> and recalculate balance?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="return_to" value="pay">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete Payment"><?= svg_icon('trash', 15) ?></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
