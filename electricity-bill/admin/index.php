<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$stats = $mysqli->query("SELECT
  (SELECT COUNT(*) FROM users WHERE role='user') users,
  (SELECT COUNT(*) FROM bills) bills,
  (SELECT COALESCE(SUM(bill_amount),0) FROM bills WHERE payment_status='Paid') revenue,
  (SELECT COUNT(*) FROM bills WHERE payment_status='Unpaid') unpaid
")->fetch_assoc();

$MONTHS = months();
$recent = $mysqli->query("SELECT b.*, u.full_name FROM bills b JOIN users u ON u.id=b.user_id ORDER BY b.generated_date DESC LIMIT 10");
$page_title = 'Admin';
$_root = '../';
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="../assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script></head><body>
<nav class="topnav">
  <div class="brand">⚡ Admin Panel</div>
  <div class="menu">
    <a href="index.php">Overview</a>
    <a href="users.php">Users</a>
    <a href="bills.php">All Bills</a>
    <a href="../dashboard.php">User View</a>
    <a href="../logout.php" class="logout">Logout</a>
  </div>
</nav>
<main class="container">
<?php if ($m = flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?>
<h1 style="margin:0 0 20px">Admin Dashboard</h1>
<div class="grid grid-5">
  <div class="stat blue"><div class="label">Users</div><div class="value"><?= (int)$stats['users'] ?></div></div>
  <div class="stat blue"><div class="label">Total Bills</div><div class="value"><?= (int)$stats['bills'] ?></div></div>
  <div class="stat green"><div class="label">Revenue</div><div class="value"><?= format_inr($stats['revenue']) ?></div></div>
  <div class="stat red"><div class="label">Unpaid</div><div class="value"><?= (int)$stats['unpaid'] ?></div></div>
  <div class="stat blue"><div class="label">Actions</div><div class="value"><a href="users.php" style="font-size:14px">Manage</a></div></div>
</div>
<div class="card"><h2>Recent Bills (all users)</h2>
<table><thead><tr><th>ID</th><th>User</th><th>Meter</th><th>Period</th><th>Amount</th><th>Status</th></tr></thead><tbody>
<?php while ($b = $recent->fetch_assoc()): ?>
<tr>
  <td>#<?= (int)$b['id'] ?></td>
  <td><?= e($b['full_name']) ?></td>
  <td><?= e($b['meter_number']) ?></td>
  <td><?= e($MONTHS[$b['bill_month']-1].' '.$b['bill_year']) ?></td>
  <td><?= format_inr($b['bill_amount']) ?></td>
  <td><span class="badge <?= $b['payment_status']==='Paid'?'paid':'unpaid' ?>"><?= e($b['payment_status']) ?></span></td>
</tr>
<?php endwhile; ?>
</tbody></table>
</div>
</main></body></html>
