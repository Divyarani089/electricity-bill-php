<?php
require_once 'includes/functions.php';
require_login();
$id  = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
$sql = is_admin() ? "SELECT * FROM bills WHERE id=?" : "SELECT * FROM bills WHERE id=? AND user_id=$uid";
$stmt = $mysqli->prepare($sql); $stmt->bind_param('i', $id); $stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if (!$b) redirect('history.php');

if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_FILES['file']['tmp_name'])) {
    csrf_check();
    $allowed = ['jpg','jpeg','png','pdf'];
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed) || $_FILES['file']['size'] > 5*1024*1024) {
        flash('error','Only JPG/PNG/PDF up to 5MB allowed.');
    } else {
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        $fname = 'bill_'.$id.'_'.time().'.'.$ext;
        move_uploaded_file($_FILES['file']['tmp_name'], UPLOAD_DIR.$fname);
        $upd = $mysqli->prepare('UPDATE bills SET bill_copy=? WHERE id=?');
        $upd->bind_param('si', $fname, $id);
        $upd->execute();
        flash('success','Bill copy uploaded');
        redirect('view_bill.php?id='.$id);
    }
}
$page_title = 'Upload Bill Copy';
include 'includes/header.php';
?>
<div class="card" style="max-width:480px;margin:20px auto">
  <h2>Upload Bill Copy</h2>
  <p style="color:#64748b;font-size:13px">Bill #<?= (int)$b['id'] ?> — JPG, PNG, or PDF (max 5MB)</p>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="form-row"><input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required></div>
    <button class="btn" style="width:100%">Upload</button>
  </form>
  <?php if ($b['bill_copy']): ?><p style="margin-top:12px;font-size:13px">Current: <a href="<?= UPLOAD_URL . e($b['bill_copy']) ?>" target="_blank"><?= e($b['bill_copy']) ?></a></p><?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
