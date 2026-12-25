<div class="page-header no-print">
  <h1>Official Fee Receipt</h1>
  <div class="inline-form">
    <button type="button" onclick="window.print()" class="btn">Print Receipt</button>
    <a href="<?= e(Auth::role() === 'student' ? url('fee/myFees') : url('fee/index')) ?>" class="btn btn-outline">Back</a>
  </div>
</div>

<div class="card" style="max-width:680px; margin:auto;">
  <div style="display:flex; justify-content:space-between; border-bottom:2px solid var(--primary); padding-bottom:10px; margin-bottom:14px;">
    <div>
      <h2 style="margin:0;"><?= e(APP_NAME) ?></h2>
      <small><?= e(APP_SUBTITLE) ?></small>
    </div>
    <div style="text-align:right;">
      <strong>Receipt #: <?= e($receipt['receipt_no']) ?></strong><br>
      <small>Date: <?= e($receipt['paid_on']) ?></small>
    </div>
  </div>
  <table>
    <tr><th>Student Name</th><td><?= e($receipt['student_name']) ?></td><th>Roll No</th><td><?= e($receipt['roll_no']) ?></td></tr>
    <tr><th>Program</th><td><?= e($receipt['program']) ?></td><th>Fee Title</th><td><?= e($receipt['fee_title']) ?></td></tr>
    <tr><th>Payment Method</th><td><?= e($receipt['method']) ?></td><th>Received By</th><td><?= e($receipt['received_by_name'] ?? 'Student Online Sandbox') ?></td></tr>
    <tr><th>Amount Paid Now</th><td><strong>PKR <?= number_format((float)$receipt['amount'], 2) ?></strong></td><th>Total Fee Status</th><td><?= status_badge($receipt['fee_status']) ?></td></tr>
    <tr><th>Total Billed</th><td>PKR <?= number_format((float)$receipt['total_amount'], 2) ?></td><th>Total Paid to Date</th><td>PKR <?= number_format((float)$receipt['amount_paid'], 2) ?></td></tr>
  </table>
</div>
