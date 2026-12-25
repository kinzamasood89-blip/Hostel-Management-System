<?php
$favicon = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%231e3a5f'/%3E%3Cpath d='M6 15l10-8 10 8v11h-7v-7h-6v7H6z' fill='%23f0a500'/%3E%3C/svg%3E";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - <?= e(APP_NAME) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e($favicon) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="login-wrap">
  <div class="login-shape s1"></div>
  <div class="login-shape s2"></div>
  <div class="login-box">
    <div class="login-logo"><?= svg_icon('rooms', 24) ?></div>
    <h1><?= e(APP_NAME) ?></h1>
    <p class="sub"><?= e(APP_SUBTITLE) ?> &mdash; Sign in to continue</p>

    <?php foreach (Flash::getAll() as $f): ?>
      <div class="alert alert-<?= e($f['type'] === 'error' ? 'error' : 'success') ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <?php if (!empty($error)): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('auth/login')) ?>" data-validate>
      <?= Csrf::field() ?>
      <div class="form-group">
        <label for="login">Username or Email</label>
        <div class="input-icon-wrap">
          <span class="input-icon"><?= svg_icon('users', 16) ?></span>
          <input type="text" id="login" name="login" class="form-control" value="<?= e($loginValue ?? '') ?>" placeholder="Enter username or email" required autofocus>
        </div>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-icon-wrap">
          <span class="input-icon"><?= svg_icon('lock', 16) ?></span>
          <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
          <button type="button" id="togglePassword" class="toggle-pw" aria-label="Show password">Show</button>
        </div>
      </div>
      <button type="submit" class="btn" style="width:100%; padding:10px 14px;">Sign In</button>
    </form>
  </div>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
