<?php
// Simple printable HTML "PDF" — opens print dialog. Works without external libs.
require_once 'includes/functions.php';
require_login();
$id  = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
$sql = is_admin() ? "SELECT b.*, u.full_name owner, u.email FROM bills b JOIN users u ON u.id=b.user_id WHERE b.id=?"
                  : "SELECT b.*, u.full_name owner, u.email FROM bills b JOIN users u ON u.id=b.user_id WHERE b.id=? AND b.user_id=$uid";
$stmt = $mysqli->prepare($sql); $stmt->bind_param('i',$id); $stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if (!$b) die('Not found');
$MONTHS = months();
$calc = calculate_bill($b['units_consumed']);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Bill_<?= (int)$b['id'] ?></title>
<style>
  body{font-family:Arial,sans-serif;color:#111;max-width:780px;margin:24px auto;padding:0 20px}
  .head{display:flex;justify-content:space-between;border-bottom:3px solid #2563eb;padding-bottom:12px;margin-bottom:20px}
  .head h1{color:#2563eb;margin:0}
  table{width:100%;border-collapse:collapse;margin-top:14px}
  th,td{border:1px solid #cbd5e1;padding:8px;text-align:left;font-size:13px}
  th{background:#f1f5f9}
  .grid{display:grid;grid-template-columns:1fr 1fr;gap:6px 20px;font-size:13px;margin:10px 0}
  .total{background:#2563eb;color:white;font-weight:700}
  .btn{background:#2563eb;color:white;padding:10px 20px;border:none;border-radius:6px;cursor:pointer}
  @media print { .btn{display:none} }
</style></head><body>
<div class="head">
  <div><h1>⚡ ELECTRICITY BILL</h1><p style="margin:4px 0;color:#64748b"><?= e(APP_NAME) ?></p></div>
  <div style="text-align:right"><strong>Bill #<?= (int)$b['id'] ?></strong><br><small>Status: <?= e($b['payment_status']) ?></small></div>
</div>
<div class="grid">
  <div><strong>Customer:</strong> <?= e($b['customer_name']) ?></div>
  <div><strong>Meter Number:</strong> <?= e($b['meter_number']) ?></div>
  <div><strong>Email:</strong> <?= e($b['email']) ?></div>
  <div><strong>Period:</strong> <?= e($MONTHS[$b['bill_month']-1].' '.$b['bill_year']) ?></div>
  <div><strong>Generated Date:</strong> <?= e($b['generated_date']) ?></div>
  <div><strong>Due Date:</strong> <?= e($b['due_date']) ?></div>
  <div><strong>Previous Reading:</strong> <?= (int)$b['previous_reading'] ?></div>
  <div><strong>Current Reading:</strong> <?= (int)$b['current_reading'] ?></div>
</div>
<table>
  <thead><tr><th>Units</th><th>Rate/Unit</th><th>Subtotal</th></tr></thead>
  <tbody>
    <?php foreach ($calc['breakdown'] as $s): ?>
      <tr><td><?= (int)$s['units'] ?></td><td>₹<?= number_format($s['rate'],2) ?></td><td>₹<?= number_format($s['subtotal'],2) ?></td></tr>
    <?php endforeach; ?>
    <tr class="total"><td colspan="2">Total Amount (<?= (int)$b['units_consumed'] ?> units)</td><td><?= format_inr($b['bill_amount']) ?></td></tr>
  </tbody>
</table>
<p style="font-size:12px;color:#64748b;margin-top:20px">Please pay before the due date to avoid late fees. This is a computer-generated bill.</p>
<button class="btn" onclick="window.print()">🖨 Print / Save as PDF</button>
<script>window.addEventListener('load',()=>setTimeout(()=>window.print(),400));</script>
</body></html>
