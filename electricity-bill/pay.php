<?php
require_once 'includes/functions.php';
require_login();
$id  = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
$stmt = $mysqli->prepare("SELECT * FROM bills WHERE id=? AND user_id=?");
$stmt->bind_param('ii', $id, $uid);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if (!$b) redirect('history.php');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $today = date('Y-m-d');
    $mysqli->prepare("UPDATE bills SET payment_status='Paid', paid_date=? WHERE id=?")->execute();
    $stmt = $mysqli->prepare("UPDATE bills SET payment_status='Paid', paid_date=? WHERE id=?");
    $stmt->bind_param('si', $today, $id);
    $stmt->execute();
    flash('success', 'Payment recorded (demo)');
    redirect('view_bill.php?id='.$id);
}
$page_title = 'Pay Bill';
include 'includes/header.php';
?>
<div class="card" style="max-width:480px;margin:20px auto">
  <h2>Payment (Demo)</h2>
  <p>Amount to pay: <strong><?= format_inr($b['bill_amount']) ?></strong></p>
  <p style="color:#64748b;font-size:13px">This is a mock gateway. Click "Pay Now" to mark the bill Paid.</p>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="form-row"><label>Card Number</label><input value="4111 1111 1111 1111" readonly></div>
    <div class="form-grid">
      <div><label>Expiry</label><input value="12/28" readonly></div>
      <div><label>CVV</label><input value="123" readonly></div>
    </div>
    <button class="btn green" style="width:100%;margin-top:12px">Pay Now</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
