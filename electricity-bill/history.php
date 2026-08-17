<?php
require_once 'includes/functions.php';
require_login();
$MONTHS = months();
$uid = $_SESSION['user_id'];
$q = trim($_GET['q'] ?? '');
$m = (int)($_GET['m'] ?? 0);
$y = (int)($_GET['y'] ?? 0);

$sql = "SELECT * FROM bills WHERE user_id = ?";
$types = 'i'; $params = [$uid];
if ($q !== '')  { $sql .= " AND (meter_number LIKE ? OR customer_name LIKE ?)"; $types .= 'ss'; $like="%$q%"; $params[]=$like; $params[]=$like; }
if ($m > 0)     { $sql .= " AND bill_month = ?"; $types .= 'i'; $params[] = $m; }
if ($y > 0)     { $sql .= " AND bill_year = ?";  $types .= 'i'; $params[] = $y; }
$sql .= " ORDER BY bill_year DESC, bill_month DESC";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$rows = $stmt->get_result();

$years = $mysqli->query("SELECT DISTINCT bill_year FROM bills WHERE user_id=$uid ORDER BY bill_year DESC");

$page_title = 'Bill History';
include 'includes/header.php';
?>
<h1 style="margin:0 0 20px">Bill History</h1>
<div class="card">
  <form method="get" class="grid grid-5" style="gap:10px">
    <input name="q" value="<?= e($q) ?>" placeholder="Search meter or customer">
    <select name="m"><option value="0">All months</option>
      <?php foreach ($MONTHS as $i => $mn): ?><option value="<?= $i+1 ?>" <?= $m==$i+1?'selected':'' ?>><?= $mn ?></option><?php endforeach; ?>
    </select>
    <select name="y"><option value="0">All years</option>
      <?php while ($yr = $years->fetch_assoc()): ?><option value="<?= $yr['bill_year'] ?>" <?= $y==$yr['bill_year']?'selected':'' ?>><?= $yr['bill_year'] ?></option><?php endwhile; ?>
    </select>
    <button class="btn">Filter</button>
    <a class="btn ghost" href="history.php">Reset</a>
  </form>
</div>

<div class="card" style="padding:0;overflow-x:auto">
  <table>
    <thead><tr><th>ID</th><th>Month</th><th>Meter</th><th>Units</th><th>Amount</th><th>Status</th><th>Generated</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if ($rows->num_rows === 0): ?><tr><td colspan="8" style="text-align:center;padding:32px;color:#64748b">No bills found</td></tr><?php endif; ?>
    <?php while ($b = $rows->fetch_assoc()): ?>
      <tr>
        <td>#<?= (int)$b['id'] ?></td>
        <td><?= e($MONTHS[$b['bill_month']-1].' '.$b['bill_year']) ?></td>
        <td><?= e($b['meter_number']) ?></td>
        <td><?= (int)$b['units_consumed'] ?></td>
        <td><?= format_inr($b['bill_amount']) ?></td>
        <td><span class="badge <?= $b['payment_status']==='Paid'?'paid':'unpaid' ?>"><?= e($b['payment_status']) ?></span></td>
        <td><?= e($b['generated_date']) ?></td>
        <td class="actions">
          <a class="btn sm ghost" href="view_bill.php?id=<?= (int)$b['id'] ?>">View</a>
          <a class="btn sm ghost" href="bill_pdf.php?id=<?= (int)$b['id'] ?>" target="_blank">PDF</a>
          <a class="btn sm ghost" href="upload_copy.php?id=<?= (int)$b['id'] ?>">Copy</a>
          <?php if ($b['payment_status'] === 'Unpaid'): ?>
            <a class="btn sm green" href="pay.php?id=<?= (int)$b['id'] ?>">Pay</a>
          <?php endif; ?>
          <a class="btn sm red" href="delete_bill.php?id=<?= (int)$b['id'] ?>" onclick="return confirm('Delete this bill?')">Del</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
