<div class="page-header">
  <h1>Backup &amp; Recovery (NFR-08)</h1>
</div>

<div class="form-grid">
  <div class="card">
    <h2>Create Database Backup</h2>
    <p>Generates a full pure-PHP <code>.sql</code> dump in <code>storage/backups/</code> without requiring <code>mysqldump</code>.</p>
    <form method="post" action="<?= e(url('backup/create')) ?>">
      <?= Csrf::field() ?>
      <button type="submit" class="btn">Create SQL Backup Now</button>
    </form>
  </div>

  <div class="card">
    <h2>Restore from Uploaded .SQL File</h2>
    <form method="post" action="<?= e(url('backup/restore')) ?>" enctype="multipart/form-data" data-confirm="Restoring will overwrite current database tables. Continue?">
      <?= Csrf::field() ?>
      <div class="form-group">
        <input type="file" name="sql_file" accept=".sql" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-danger">Upload &amp; Restore</button>
    </form>
  </div>
</div>

<div class="card">
  <h2>Saved Backups</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>File</th><th>Size</th><th>Created</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$files): ?>
        <?= empty_state('No backups created yet.', 4) ?>
      <?php else: foreach ($files as $f): ?>
        <tr>
          <td><strong><?= e($f['name']) ?></strong></td>
          <td><?= number_format($f['size'] / 1024, 1) ?> KB</td>
          <td><?= e(date('Y-m-d H:i:s', $f['mtime'])) ?></td>
          <td>
            <div class="action-group">
              <a href="<?= e(url('backup/download', ['file' => $f['name']])) ?>" class="btn btn-sm btn-outline">Download</a>
              <form method="post" action="<?= e(url('backup/restore')) ?>" data-confirm="Restore database from <?= e($f['name']) ?>? Current data will be replaced." style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="backup_file" value="<?= e($f['name']) ?>">
                <button type="submit" class="btn btn-sm btn-secondary">Restore</button>
              </form>
              <form method="post" action="<?= e(url('backup/delete')) ?>" class="js-confirm-delete" data-message="Delete backup file <?= e($f['name']) ?>?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="file" value="<?= e($f['name']) ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete Backup"><?= svg_icon('trash', 15) ?></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
