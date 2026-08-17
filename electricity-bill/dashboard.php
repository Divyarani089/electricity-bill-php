<?php
require_once 'includes/functions.php';
require_login();
$uid = $_SESSION['user_id'];
$r = $mysqli->query("SELECT COUNT(*) c, COALESCE(SUM(units_consumed),0) u, COALESCE(SUM(bill_amount),0) a,
    SUM(payment_status='Paid') paid, SUM(payment_status='Unpaid') unpaid FROM bills WHERE user_id=$uid")->fetch_assoc();

$chart = $mysqli->query("SELECT bill_month, bill_year, SUM(units_consumed) units, SUM(bill_amount) amount
  FROM bills WHERE user_id=$uid GROUP BY bill_year, bill_month ORDER BY bill_year, bill_month LIMIT 12");
$labels = []; $units = []; $amt = [];
$MONTHS = months();
while ($row = $chart->fetch_assoc()) {
    $labels[] = substr($MONTHS[$row['bill_month']-1],0,3).' '.substr($row['bill_year'],-2);
    $units[]  = (int)$row['units'];
    $amt[]    = (float)$row['amount'];
}
$recent = $mysqli->query("SELECT * FROM bills WHERE user_id=$uid ORDER BY generated_date DESC LIMIT 5");
$page_title = 'Dashboard';
include 'includes/header.php';
?>
<h1 style="margin:0 0 6px">Dashboard</h1>
<p style="color:#64748b;margin:0 0 20px">Overview of your electricity bills</p>

<div class="grid grid-5">
  <div class="stat blue"><div class="label">Total Bills</div><div class="value"><?= (int)$r['c'] ?></div></div>
  <div class="stat blue"><div class="label">Units Used</div><div class="value"><?= (int)$r['u'] ?></div></div>
  <div class="stat green"><div class="label">Total Amount</div><div class="value"><?= format_inr($r['a']) ?></div></div>
  <div class="stat green"><div class="label">Paid</div><div class="value"><?= (int)$r['paid'] ?></div></div>
  <div class="stat red"><div class="label">Unpaid</div><div class="value"><?= (int)$r['unpaid'] ?></div></div>
</div>

<div class="card"><h2>Monthly Consumption</h2>
  <?php if (empty($labels)): ?><p style="color:#64748b">No bills yet. <a href="new_bill.php">Create your first bill</a>.</p>
  <?php else: ?><canvas id="chart" height="90"></canvas>
  <script>
    new Chart(document.getElementById('chart'), {
      type: 'line',
      data: { labels: <?= json_encode($labels) ?>, datasets: [
        { label: 'Units', data: <?= json_encode($units) ?>, borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.1)', tension: .3 },
        { label: 'Amount (₹)', data: <?= json_encode($amt) ?>, borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,.1)', tension: .3 }
      ] },
      options: { responsive: true, plugins: { legend: { position: 'top' } } }
    });
  </script>
  <?php endif; ?>
</div>

<div class="card"><h2>Recent Bills</h2>
<?php if ($recent->num_rows === 0): ?><p style="color:#64748b">No bills yet.</p>
<?php else: ?>
<table><thead><tr><th>Month</th><th>Meter</th><th>Units</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>
<?php while ($b = $recent->fetch_assoc()): ?>
<tr>
  <td><?= e($MONTHS[$b['bill_month']-1].' '.$b['bill_year']) ?></td>
  <td><?= e($b['meter_number']) ?></td>
  <td><?= (int)$b['units_consumed'] ?></td>
  <td><?= format_inr($b['bill_amount']) ?></td>
  <td><span class="badge <?= $b['payment_status']==='Paid'?'paid':'unpaid' ?>"><?= e($b['payment_status']) ?></span></td>
  <td><a class="btn sm ghost" href="view_bill.php?id=<?= (int)$b['id'] ?>">View</a></td>
</tr>
<?php endwhile; ?>
</tbody></table>
<?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
