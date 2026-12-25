<div class="page-header">
  <h1>User Accounts</h1>
</div>

<div class="card">
  <h2>Create User Account (UserFactory)</h2>
  <form method="post" action="<?= e(url('user/create')) ?>" class="form-grid" data-validate>
    <?= Csrf::field() ?>
    <div class="form-group">
      <label>Role *</label>
      <select id="userRoleSelect" name="role" class="form-control" required>
        <?php foreach ($roles as $r): ?>
          <option value="<?= e($r['name']) ?>"><?= e(ucfirst($r['name'])) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Full Name *</label>
      <input type="text" name="full_name" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Username *</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Email *</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control">
    </div>
    <div class="form-group">
      <label>Password (min 6) *</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div id="userRollWrap" class="form-group" style="display:none;">
      <label>Student Roll No *</label>
      <input type="text" name="roll_no" class="form-control">
    </div>
    <div id="userDesigWrap" class="form-group">
      <label>Staff Designation</label>
      <input type="text" name="designation" class="form-control" placeholder="e.g., Assistant Warden">
    </div>
    <div class="form-group" style="display:flex; align-items:flex-end;">
      <button type="submit" class="btn">Create Account</button>
    </div>
  </form>
</div>

<div class="card">
  <div class="table-toolbar">
    <h2 style="margin:0;">Existing Accounts</h2>
    <input type="search" class="form-control table-search js-table-search" placeholder="Filter users...">
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Username</th><th>Full Name</th><th>Email</th><th>Role</th><th>Code/Desig</th><th>Last Login</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><strong><?= e($u['username']) ?></strong></td>
          <td><?= e($u['full_name']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e(ucfirst($u['role_name'])) ?></td>
          <td><?= e($u['staff_code'] ? $u['staff_code'] . ' (' . $u['designation'] . ')' : '-') ?></td>
          <td><?= e($u['last_login'] ?? 'Never') ?></td>
          <td><?= status_badge((int)$u['is_active'] === 1 ? 'Active' : 'Inactive') ?></td>
          <td>
            <?php if ((int)$u['id'] !== (int)Auth::id()): ?>
            <div class="action-group">
              <form method="post" action="<?= e(url('user/toggleActive')) ?>" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <button type="submit" class="btn btn-sm <?= (int)$u['is_active'] === 1 ? 'btn-secondary' : 'btn-success' ?>">
                  <?= (int)$u['is_active'] === 1 ? 'Disable' : 'Enable' ?>
                </button>
              </form>
              <?php if ($u['role_name'] !== 'student'): ?>
              <form method="post" action="<?= e(url('user/delete')) ?>" class="js-confirm-delete" data-message="Delete staff account <?= e($u['username']) ?>? This cannot be undone." style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <button type="submit" class="btn-icon btn-icon-danger" title="Delete Staff"><?= svg_icon('trash', 15) ?></button>
              </form>
              <?php endif; ?>
            </div>
            <?php else: ?>
              Current
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
