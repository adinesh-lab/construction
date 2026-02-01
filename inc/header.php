<?php require_once __DIR__.'/auth.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>AK Builders - Smart Construction</title>
  <link rel="stylesheet" href="/construction/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="/construction">AK Builders</a>
    <nav>
      <a href="/construction">Home</a>
      <a href="/construction/about.php">About</a>
      <a href="/construction/contact.php">Contact</a>
      <?php if(!empty(current_user())): ?>
        <a href="/construction/auth/logout.php">Logout (<?php echo esc(current_user()['name']); ?>)</a>
      <?php else: ?>
        <a href="/construction/auth/login.php">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main>
