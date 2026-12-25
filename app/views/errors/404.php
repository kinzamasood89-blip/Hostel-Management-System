<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>404 Not Found</title>
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body style="padding:40px; max-width:600px; margin:auto;">
  <div class="card">
    <h1>404 - Page Not Found</h1>
    <p>The requested page could not be found.</p>
    <a href="<?= e(url('dashboard/index')) ?>" class="btn">Return Home</a>
  </div>
</body>
</html>
