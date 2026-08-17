<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id === (int)$_SESSION['user_id']) { flash('error','Cannot modify your own admin account'); redirect('users.php'); }
    if ($action==='make_admin')   $mysqli->query("UPDATE users SET role='admin' WHERE id=$id");
    if ($action==='revoke_admin') $mysqli->query("UPDATE users SET role='user' WHERE id=$id");
    if ($action==='delete')       $mysqli->query("DELETE FROM users WHERE id=$id");
    flash('success','User updated'); redirect('users.php');
}
$users = $mysqli->query("SELECT u.*, COUNT(b.id) bill_count FROM users u LEFT JOIN bills b ON b.user_id=u.id GROUP BY u.id ORDER BY u.created_at DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Users — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<nav class="topnav"><div class="brand">⚡ Admin Panel</div><div class="menu">
  <a href="index.php">Overview</a><a href="users.php">Users</a><a href="bills.php">All Bills</a>
  <a href="../dashboard.php">User View</a><a href="../logout.php" class="logout">Logout</a>
</div></nav>
<main class="container">
<?php if ($m = flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')):   ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
<h1 style="margin:0 0 20px">User Management</h1>
<div class="card" style="padding:0;overflow-x:auto">
<table>
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Role</th><th>Bills</th><th>Joined</th><th>Actions</th></tr></thead>
<tbody>
<?php while ($u = $users->fetch_assoc()): ?>
<tr>
  <td>#<?= (int)$u['id'] ?></td>
  <td><?= e($u['full_name']) ?></td>
  <td><?= e($u['email']) ?></td>
  <td><?= e($u['mobile']) ?></td>
  <td><span class="badge <?= $u['role']==='admin'?'paid':'unpaid' ?>"><?= e($u['role']) ?></span></td>
  <td><?= (int)$u['bill_count'] ?></td>
  <td><?= e(date('Y-m-d', strtotime($u['created_at']))) ?></td>
  <td class="actions">
    <form method="post" style="display:inline">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
      <?php if ($u['role']==='user'): ?>
        <button class="btn sm" name="action" value="make_admin">Make Admin</button>
      <?php else: ?>
        <button class="btn sm ghost" name="action" value="revoke_admin">Revoke</button>
      <?php endif; ?>
      <button class="btn sm red" name="action" value="delete" onclick="return confirm('Delete this user and all their bills?')">Delete</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</tbody></table>
</div>
</main></body></html>
