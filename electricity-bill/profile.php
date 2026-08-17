<?php
require_once 'includes/functions.php';
require_login();
$u = current_user();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    if (!empty($_POST['update_profile'])) {
        $name = trim($_POST['full_name']); $mob = trim($_POST['mobile']); $addr = trim($_POST['address']);
        $stmt = $mysqli->prepare('UPDATE users SET full_name=?, mobile=?, address=? WHERE id=?');
        $stmt->bind_param('sssi', $name, $mob, $addr, $u['id']);
        $stmt->execute();
        flash('success','Profile updated'); redirect('profile.php');
    }
    if (!empty($_POST['change_password'])) {
        $old = $_POST['old_password']; $new = $_POST['new_password'];
        $row = $mysqli->query("SELECT password FROM users WHERE id=".$u['id'])->fetch_assoc();
        if (!password_verify($old, $row['password'])) { flash('error','Current password wrong'); redirect('profile.php'); }
        if (strlen($new) < 6) { flash('error','New password ≥ 6 chars'); redirect('profile.php'); }
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $stmt = $mysqli->prepare('UPDATE users SET password=? WHERE id=?');
        $stmt->bind_param('si', $hash, $u['id']);
        $stmt->execute();
        flash('success','Password changed'); redirect('profile.php');
    }
}
$page_title = 'Profile';
include 'includes/header.php';
?>
<h1 style="margin:0 0 20px">Profile</h1>
<div class="grid grid-2">
  <div class="card"><h2>Personal Details</h2>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="update_profile" value="1">
      <div class="form-row"><label>Full Name</label><input name="full_name" value="<?= e($u['full_name']) ?>" required></div>
      <div class="form-row"><label>Email</label><input value="<?= e($u['email']) ?>" disabled></div>
      <div class="form-row"><label>Mobile</label><input name="mobile" value="<?= e($u['mobile']) ?>"></div>
      <div class="form-row"><label>Address</label><textarea name="address" rows="3"><?= e($u['address']) ?></textarea></div>
      <button class="btn">Save Changes</button>
    </form>
  </div>
  <div class="card"><h2>Change Password</h2>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="change_password" value="1">
      <div class="form-row"><label>Current Password</label><input type="password" name="old_password" required></div>
      <div class="form-row"><label>New Password</label><input type="password" name="new_password" required minlength="6"></div>
      <button class="btn ghost">Update Password</button>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
