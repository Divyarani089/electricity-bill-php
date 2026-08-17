<?php
require_once 'includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mob   = trim($_POST['mobile'] ?? '');
    $addr  = trim($_POST['address'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        flash('error', 'Fill all fields; password ≥ 6 chars, valid email.');
    } else {
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            flash('error', 'Email already registered.');
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $stmt = $mysqli->prepare('INSERT INTO users (full_name, email, mobile, address, password) VALUES (?,?,?,?,?)');
            $stmt->bind_param('sssss', $name, $email, $mob, $addr, $hash);
            $stmt->execute();
            flash('success', 'Account created — please sign in.');
            redirect('login.php');
        }
    }
}
$page_title = 'Register — ' . APP_NAME;
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($page_title) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="auth-wrap"><div class="auth-card">
<h1>⚡ Create Account</h1><p class="sub">Register to manage your electricity bills</p>
<?php if ($m = flash('error')): ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <div class="form-row"><label>Full Name</label><input name="full_name" required></div>
  <div class="form-row"><label>Email</label><input name="email" type="email" required></div>
  <div class="form-row"><label>Mobile</label><input name="mobile" required></div>
  <div class="form-row"><label>Address</label><textarea name="address" rows="2"></textarea></div>
  <div class="form-row"><label>Password</label><input name="password" type="password" required minlength="6"></div>
  <button class="btn" style="width:100%">Register</button>
</form>
<p style="text-align:center;margin-top:16px;font-size:14px">Already have an account? <a href="login.php">Sign in</a></p>
</div></div></body></html>
