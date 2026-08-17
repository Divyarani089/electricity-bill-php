<?php
require_once 'includes/functions.php';
require_login();
$uid = $_SESSION['user_id'];
$MONTHS = months();

$monthly = [];
for ($i=1;$i<=12;$i++) $monthly[$i] = ['units'=>0,'amount'=>0];
$r = $mysqli->query("SELECT bill_month, SUM(units_consumed) u, SUM(bill_amount) a FROM bills WHERE user_id=$uid GROUP BY bill_month");
while ($row = $r->fetch_assoc()) $monthly[(int)$row['bill_month']] = ['units'=>(int)$row['u'],'amount'=>(float)$row['a']];

$labels = array_map(fn($m)=>substr($m,0,3), $MONTHS);
$units  = array_map(fn($x)=>$x['units'],  $monthly);
$amts   = array_map(fn($x)=>$x['amount'], $monthly);

$s = $mysqli->query("SELECT SUM(payment_status='Paid') p, SUM(payment_status='Unpaid') up, COUNT(*) c, SUM(bill_amount) t FROM bills WHERE user_id=$uid")->fetch_assoc();

$page_title = 'Reports';
include 'includes/header.php';
?>
<h1 style="margin:0 0 20px">Reports & Analytics</h1>
<div class="grid grid-2">
  <div class="card"><h2>Monthly Units</h2><canvas id="u" height="120"></canvas></div>
  <div class="card"><h2>Monthly Amount (₹)</h2><canvas id="a" height="120"></canvas></div>
  <div class="card"><h2>Payment Status</h2><canvas id="p" height="120"></canvas></div>
  <div class="card"><h2>Summary</h2>
    <table>
      <tr><td>Total Bills</td><td><strong><?= (int)$s['c'] ?></strong></td></tr>
      <tr><td>Total Amount</td><td><strong><?= format_inr($s['t']) ?></strong></td></tr>
      <tr><td>Paid</td><td><strong><?= (int)$s['p'] ?></strong></td></tr>
      <tr><td>Unpaid</td><td><strong><?= (int)$s['up'] ?></strong></td></tr>
      <tr><td>Average / bill</td><td><strong><?= format_inr($s['c']>0 ? $s['t']/$s['c'] : 0) ?></strong></td></tr>
    </table>
  </div>
</div>
<script>
const L = <?= json_encode($labels) ?>;
new Chart(document.getElementById('u'), {type:'bar',data:{labels:L,datasets:[{label:'Units',data:<?= json_encode($units) ?>,backgroundColor:'#2563eb'}]}});
new Chart(document.getElementById('a'), {type:'line',data:{labels:L,datasets:[{label:'Amount (₹)',data:<?= json_encode($amts) ?>,borderColor:'#16a34a',backgroundColor:'rgba(22,163,74,.15)',tension:.3,fill:true}]}});
new Chart(document.getElementById('p'), {type:'doughnut',data:{labels:['Paid','Unpaid'],datasets:[{data:[<?= (int)$s['p'] ?>,<?= (int)$s['up'] ?>],backgroundColor:['#16a34a','#dc2626']}]}});
</script>
<?php include 'includes/footer.php'; ?>
