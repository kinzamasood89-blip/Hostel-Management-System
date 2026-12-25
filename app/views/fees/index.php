<div class="page-header">
  <h1>Fee Management</h1>
  <div class="inline-form">
    <a href="<?= e(url('fee/dues')) ?>" class="btn btn-outline">Pending Dues</a>
    <a href="<?= e(url('fee/create')) ?>" class="btn">+ Create Fee</a>
  </div>
</div>

<div class="card">
  <div class="inline-form">
    <strong>Filter Status:</strong>
    <a href="<?= e(url('fee/index')) ?>" class="btn btn-sm <?= $status === '' ? '' : 'btn-outline' ?>">All</a>
    <a href="<?= e(url('fee/index', ['status' => 'Unpaid'])) ?>" class="btn btn-sm <?= $status === 'Unpaid' ? '' : 'btn-outline' ?>">Unpaid</a>
    <a href="<?= e(url('fee/index', ['status' => 'Partial'])) ?>" class="btn btn-sm <?= $status === 'Partial' ? '' : 'btn-outline' ?>">Partial</a>
    <a href="<?= e(url('fee/index', ['status' => 'Paid'])) ?>" class="btn btn-sm <?= $status === 'Paid' ? '' : 'btn-outline' ?>">Paid</a>
  </div>
</div>

<div class="card">
  <div class="table-toolbar">
    <h2 style="margin:0;">Fee Invoices</h2>
    <input type="search" class="form-control table-search js-table-search" placeholder="Filter fees...">
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Student</th><th>Title</th><th>Total</th><th>Paid</th><th>Remaining</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php if (!$fees): ?>
        <?= empty_state('No fee records found.', 8) ?>
      <?php else: foreach ($fees as $f): $rem = max(0, (float)$f['total_amount'] - (float)$f['amount_paid']); ?>
        <tr>
          <td><?= e($f['roll_no'] . ' - ' . $f['student_name']) ?></td>
          <td><?= e($f['fee_title']) ?></td>
          <td>PKR <?= number_format((float)$f['total_amount'], 2) ?></td>
          <td>PKR <?= number_format((float)$f['amount_paid'], 2) ?></td>
          <td>PKR <?= number_format($rem, 2) ?></td>
          <td><?= e($f['due_date']) ?></td>
          <td><?= status_badge($f['status']) ?></td>
          <td>
            <div class="action-group">
              <?php if ($f['status'] !== 'Paid'): ?>
                <a href="<?= e(url('fee/recordPayment', ['fee_id' => $f['id']])) ?>" class="btn btn-sm btn-accent">Record Payment</a>
              <?php else: ?>
                <a href="<?= e(url('fee/recordPayment', ['fee_id' => $f['id']])) ?>" class="btn btn-sm btn-outline">Payments</a>
              <?php endif; ?>
              <form method="post" action="<?= e(url('fee/delete')) ?>" class="js-confirm-delete" data-message="Delete fee invoice for <?= e($f['student_name']) ?>?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete Fee"><?= svg_icon('trash', 15) ?></button>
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
  <h2>Recent Fee Receipts</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Receipt No</th><th>Student</th><th>Fee</th><th>Amount</th><th>Method</th><th>Paid On</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$recentPayments): ?>
        <?= empty_state('No recent payments.', 7) ?>
      <?php else: foreach ($recentPayments as $p): ?>
        <tr>
          <td><strong><?= e($p['receipt_no']) ?></strong></td>
          <td><?= e($p['roll_no'] . ' - ' . $p['student_name']) ?></td>
          <td><?= e($p['fee_title']) ?></td>
          <td>PKR <?= number_format((float)$p['amount'], 2) ?></td>
          <td><?= e($p['method']) ?></td>
          <td><?= e($p['paid_on']) ?></td>
          <td>
            <div class="action-group">
              <a href="<?= e(url('fee/receipt', ['payment_id' => $p['id']])) ?>" class="btn btn-sm btn-outline">Receipt</a>
              <form method="post" action="<?= e(url('fee/deletePayment')) ?>" class="js-confirm-delete" data-message="Delete payment <?= e($p['receipt_no']) ?> and recalculate fee balance?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="return_to" value="index">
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
