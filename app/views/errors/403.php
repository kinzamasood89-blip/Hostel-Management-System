<div class="card">
  <h1>403 - Access Denied</h1>
  <p><?= e($message ?? 'You do not have permission to view this resource.') ?></p>
  <a href="<?= e(url('dashboard/index')) ?>" class="btn">Back to Dashboard</a>
</div>
