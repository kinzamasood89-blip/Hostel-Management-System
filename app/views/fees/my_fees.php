<div class="page-header">
  <h1>My Hostel Fees</h1>
</div>

<div class="card">
  <h2>Fee Invoices</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Title</th><th>Total</th><th>Paid</th><th>Remaining</th><th>Due Date</th><th>Status</th><th>Pay (Sandbox)</th></tr></thead>
      <tbody>
      <?php if (!$fees): ?>
        <tr><td colspan="7">No fee invoices found.</td></tr>
      <?php else: foreach ($fees as $f): $rem = round((float)$f['total_amount'] - (float)$f['amount_paid'], 2); ?>
        <tr>
          <td><?= e($f['fee_title']) ?></td>
          <td>PKR <?= number_format((float)$f['total_amount'], 2) ?></td>
          <td>PKR <?= number_format((float)$f['amount_paid'], 2) ?></td>
          <td>PKR <?= number_format(max(0, $rem), 2) ?></td>
          <td><?= e($f['due_date']) ?></td>
          <td><?= status_badge($f['status']) ?></td>
          <td>
            <?php if ($rem > 0): ?>
              <form method="post" action="<?= e(url('fee/paySandbox')) ?>" class="inline-form" data-confirm="Simulate Online (Sandbox) payment?">
                <?= Csrf::field() ?>
                <input type="hidden" name="fee_id" value="<?= (int)$f['id'] ?>">
                <input type="number" step="0.01" min="1" max="<?= e($rem) ?>" name="amount" value="<?= e($rem) ?>" class="form-control" style="max-width:110px;" required>
                <button type="submit" class="btn btn-sm btn-accent">Pay Hostel Fee</button>
              </form>
            <?php else: ?>
              <span class="badge badge-success">Settled</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>My Payment Receipts</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Receipt No</th><th>Fee</th><th>Amount</th><th>Method</th><th>Paid On</th><th>View</th></tr></thead>
      <tbody>
      <?php if (!$payments): ?>
        <tr><td colspan="6">No payments yet.</td></tr>
      <?php else: foreach ($payments as $p): ?>
        <tr>
          <td><strong><?= e($p['receipt_no']) ?></strong></td>
          <td><?= e($p['fee_title']) ?></td>
          <td>PKR <?= number_format((float)$p['amount'], 2) ?></td>
          <td><?= e($p['method']) ?></td>
          <td><?= e($p['paid_on']) ?></td>
          <td><a href="<?= e(url('fee/receipt', ['payment_id' => $p['id']])) ?>" class="btn btn-sm btn-outline">Receipt</a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
