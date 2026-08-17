<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$MONTHS = months();
$bills = $mysqli->query("SELECT b.*, u.full_name, u.email FROM bills b JOIN users u ON u.id=b.user_id ORDER BY b.generated_date DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>All Bills — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<nav class="topnav"><div class="brand">⚡ Admin Panel</div><div class="menu">
  <a href="index.php">Overview</a><a href="users.php">Users</a><a href="bills.php">All Bills</a>
  <a href="../dashboard.php">User View</a><a href="../logout.php" class="logout">Logout</a>
</div></nav>
<main class="container">
<h1 style="margin:0 0 20px">All Bills</h1>
<div class="card" style="padding:0;overflow-x:auto">
<table>
<thead><tr><th>ID</th><th>Owner</th><th>Meter</th><th>Period</th><th>Units</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php while ($b = $bills->fetch_assoc()): ?>
<tr>
  <td>#<?= (int)$b['id'] ?></td>
  <td><?= e($b['full_name']) ?><br><small style="color:#64748b"><?= e($b['email']) ?></small></td>
  <td><?= e($b['meter_number']) ?></td>
  <td><?= e($MONTHS[$b['bill_month']-1].' '.$b['bill_year']) ?></td>
  <td><?= (int)$b['units_consumed'] ?></td>
  <td><?= format_inr($b['bill_amount']) ?></td>
  <td><span class="badge <?= $b['payment_status']==='Paid'?'paid':'unpaid' ?>"><?= e($b['payment_status']) ?></span></td>
  <td class="actions">
    <a class="btn sm ghost" href="../view_bill.php?id=<?= (int)$b['id'] ?>">View</a>
    <a class="btn sm ghost" href="../bill_pdf.php?id=<?= (int)$b['id'] ?>" target="_blank">PDF</a>
    <a class="btn sm red" href="../delete_bill.php?id=<?= (int)$b['id'] ?>" onclick="return confirm('Delete?')">Del</a>
  </td>
</tr>
<?php endwhile; ?>
</tbody></table>
</div>
</main></body></html>
