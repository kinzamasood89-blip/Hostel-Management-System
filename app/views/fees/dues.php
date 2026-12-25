<div class="page-header">
  <h1>Pending Dues</h1>
  <a href="<?= e(url('fee/index')) ?>" class="btn btn-outline">All Fees</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Student</th><th>Phone</th><th>Title</th><th>Total</th><th>Paid</th><th>Remaining</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php if (!$dues): ?>
        <tr><td colspan="9">No pending dues.</td></tr>
      <?php else: foreach ($dues as $d): $overdue = ($d['due_date'] < date('Y-m-d')); ?>
        <tr>
          <td><?= e($d['roll_no'] . ' - ' . $d['student_name']) ?></td>
          <td><?= e($d['phone']) ?></td>
          <td><?= e($d['fee_title']) ?></td>
          <td>PKR <?= number_format((float)$d['total_amount'], 2) ?></td>
          <td>PKR <?= number_format((float)$d['amount_paid'], 2) ?></td>
          <td><strong>PKR <?= number_format((float)$d['remaining_amount'], 2) ?></strong></td>
          <td><?= e($d['due_date']) ?> <?= $overdue ? '<span class="badge badge-danger">Overdue</span>' : '' ?></td>
          <td><?= status_badge($d['status']) ?></td>
          <td><a href="<?= e(url('fee/recordPayment', ['fee_id' => $d['id']])) ?>" class="btn btn-sm btn-accent">Pay</a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
