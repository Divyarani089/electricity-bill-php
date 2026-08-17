<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($page_title ?? APP_NAME) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php if (is_logged_in()): ?>
<nav class="topnav">
  <div class="brand">⚡ <?= e(APP_NAME) ?></div>
  <div class="menu">
    <a href="dashboard.php">Dashboard</a>
    <a href="new_bill.php">New Bill</a>
    <a href="history.php">History</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">Profile</a>
    <?php if (is_admin()): ?><a href="admin/index.php" class="admin-link">Admin</a><?php endif; ?>
    <a href="logout.php" class="logout">Logout</a>
  </div>
</nav>
<?php endif; ?>
<main class="container">
<?php if ($m = flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')):   ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
