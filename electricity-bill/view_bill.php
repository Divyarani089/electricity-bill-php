<?php
require_once 'includes/functions.php';
require_login();
$id  = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
$sql = is_admin() ? "SELECT b.*, u.full_name owner FROM bills b JOIN users u ON u.id=b.user_id WHERE b.id=?"
                  : "SELECT b.*, u.full_name owner FROM bills b JOIN users u ON u.id=b.user_id WHERE b.id=? AND b.user_id=$uid";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if (!$b) { flash('error', 'Bill not found'); redirect('history.php'); }
$MONTHS = months();
$calc = calculate_bill($b['units_consumed']);
$page_title = 'Bill #'.$b['id'];
include 'includes/header.php';
?>
<a href="history.php" style="font-size:13px">← Back to History</a>
<div class="card" style="max-width:720px;margin:16px auto">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #e2e8f0;padding-bottom:12px;margin-bottom:16px">
    <div><h1 style="margin:0;color:#2563eb">⚡ Electricity Bill</h1><p style="margin:4px 0;color:#64748b">Bill ID: #<?= (int)$b['id'] ?></p></div>
    <span class="badge <?= $b['payment_status']==='Paid'?'paid':'unpaid' ?>" style="font-size:14px;padding:6px 14px"><?= e($b['payment_status']) ?></span>
  </div>

  <div class="grid grid-2" style="gap:8px 20px;font-size:14px">
    <div><strong>Customer:</strong> <?= e($b['customer_name']) ?></div>
    <div><strong>Meter No:</strong> <?= e($b['meter_number']) ?></div>
    <div><strong>Period:</strong> <?= e($MONTHS[$b['bill_month']-1].' '.$b['bill_year']) ?></div>
    <div><strong>Generated:</strong> <?= e($b['generated_date']) ?></div>
    <div><strong>Previous Reading:</strong> <?= (int)$b['previous_reading'] ?></div>
    <div><strong>Current Reading:</strong> <?= (int)$b['current_reading'] ?></div>
    <div><strong>Units Consumed:</strong> <?= (int)$b['units_consumed'] ?></div>
    <div><strong>Due Date:</strong> <?= e($b['due_date']) ?></div>
    <?php if ($b['paid_date']): ?><div><strong>Paid On:</strong> <?= e($b['paid_date']) ?></div><?php endif; ?>
  </div>

  <h3 style="margin-top:20px">Slab Breakdown</h3>
  <table><thead><tr><th>Units</th><th>Rate/Unit</th><th>Subtotal</th></tr></thead><tbody>
    <?php foreach ($calc['breakdown'] as $s): ?>
      <tr><td><?= (int)$s['units'] ?></td><td>₹<?= number_format($s['rate'],2) ?></td><td>₹<?= number_format($s['subtotal'],2) ?></td></tr>
    <?php endforeach; ?>
    <tr style="font-weight:700;background:#f1f5f9"><td colspan="2">Total</td><td><?= format_inr($b['bill_amount']) ?></td></tr>
  </tbody></table>

  <?php if (!empty($b['bill_copy'])): ?>
    <p style="margin-top:16px"><strong>Uploaded copy:</strong> <a href="<?= UPLOAD_URL . e($b['bill_copy']) ?>" target="_blank">View file</a></p>
  <?php endif; ?>

  <div style="margin-top:20px;display:flex;gap:8px;flex-wrap:wrap">
    <a class="btn" href="bill_pdf.php?id=<?= (int)$b['id'] ?>" target="_blank">Download PDF</a>
    <a class="btn ghost" href="upload_copy.php?id=<?= (int)$b['id'] ?>">Upload Copy</a>
    <?php if ($b['payment_status']==='Unpaid'): ?><a class="btn green" href="pay.php?id=<?= (int)$b['id'] ?>">Pay Bill</a><?php endif; ?>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
