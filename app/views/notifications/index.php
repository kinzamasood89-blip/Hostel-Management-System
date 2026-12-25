<div class="page-header">
  <h1>Notifications</h1>
  <div class="inline-form">
    <form method="post" action="<?= e(url('notification/markAllRead')) ?>" style="margin:0;">
      <?= Csrf::field() ?>
      <button type="submit" class="btn btn-outline">Mark All Read</button>
    </form>
    <?php if ($notifications): ?>
    <form method="post" action="<?= e(url('notification/clearAll')) ?>" class="js-confirm-delete" data-message="Clear all notifications?" style="margin:0;">
      <?= Csrf::field() ?>
      <button type="submit" class="btn btn-danger">Clear All</button>
    </form>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Message</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php if (!$notifications): ?>
        <?= empty_state('No notifications yet.', 4) ?>
      <?php else: foreach ($notifications as $n): ?>
        <tr>
          <td><?= e($n['message']) ?></td>
          <td><?= e($n['created_at']) ?></td>
          <td><?= $n['is_read'] ? '<span class="badge badge-muted">Read</span>' : '<span class="badge badge-info">Unread</span>' ?></td>
          <td>
            <div class="action-group">
              <?php if (!$n['is_read']): ?>
                <form method="post" action="<?= e(url('notification/markRead')) ?>" style="margin:0;">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                  <button type="submit" class="btn btn-sm">Mark Read</button>
                </form>
              <?php endif; ?>
              <form method="post" action="<?= e(url('notification/delete')) ?>" class="js-confirm-delete" data-message="Delete this notification?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete"><?= svg_icon('trash', 15) ?></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
