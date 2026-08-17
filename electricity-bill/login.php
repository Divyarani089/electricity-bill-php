<?php
require_once 'includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare('SELECT id, password, role, full_name FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['user_id']  = $u['id'];
        $_SESSION['role']     = $u['role'];
        $_SESSION['name']     = $u['full_name'];
        flash('success', 'Welcome, ' . $u['full_name']);
        redirect($u['role'] === 'admin' ? 'admin/index.php' : 'dashboard.php');
    }
    flash('error', 'Invalid email or password.');
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="auth-wrap"><div class="auth-card">
<h1>⚡ <?= e(APP_NAME) ?></h1><p class="sub">Sign in to your account</p>
<?php if ($m = flash('error')):   ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <div class="form-row"><label>Email</label><input name="email" type="email" required></div>
  <div class="form-row"><label>Password</label><input name="password" type="password" required></div>
  <button class="btn" style="width:100%">Sign In</button>
</form>
<p style="text-align:center;margin-top:16px;font-size:14px">No account? <a href="register.php">Register</a></p>
<p style="text-align:center;font-size:12px;color:#64748b;margin-top:8px">Default admin: admin@bill.local / admin123</p>
</div></div></body></html>
