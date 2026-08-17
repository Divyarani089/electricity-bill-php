<?php
require_once 'includes/functions.php';
require_login();
$MONTHS = months();
$prev_amt = null; $prev_break = null; $prev_units = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $customer = trim($_POST['customer_name'] ?? '');
    $meter    = trim($_POST['meter_number'] ?? '');
    $month    = (int)($_POST['bill_month'] ?? 0);
    $year     = (int)($_POST['bill_year'] ?? 0);
    $prev     = (int)($_POST['previous_reading'] ?? 0);
    $curr     = (int)($_POST['current_reading'] ?? 0);

    if ($customer === '' || $meter === '' || $month < 1 || $month > 12 || $year < 2000 || $curr < $prev) {
        flash('error', 'Check all fields — current reading must be ≥ previous.');
    } else {
        $units = $curr - $prev;
        $calc  = calculate_bill($units);
        $amount= $calc['amount'];
        $gen   = date('Y-m-d');
        $due   = date('Y-m-d', strtotime('+15 days'));
        $uid   = $_SESSION['user_id'];
        $stmt = $mysqli->prepare('INSERT INTO bills
            (user_id, customer_name, meter_number, bill_month, bill_year,
             previous_reading, current_reading, units_consumed, bill_amount,
             generated_date, due_date) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->bind_param('issiiiiidss',
            $uid, $customer, $meter, $month, $year, $prev, $curr, $units, $amount, $gen, $due);
        $stmt->execute();
        $id = $stmt->insert_id;
        flash('success', 'Bill saved: ' . format_inr($amount));
        redirect('view_bill.php?id=' . $id);
    }
}

// Live preview from GET params (optional)
$page_title = 'New Bill';
include 'includes/header.php';
?>
<h1 style="margin:0 0 20px">Bill Calculation</h1>
<div class="grid grid-2">
  <div class="card"><h2>Bill Details</h2>
    <form method="post" id="billForm">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="form-row"><label>Customer Name</label><input name="customer_name" required></div>
      <div class="form-row"><label>Meter Number</label><input name="meter_number" required></div>
      <div class="form-grid">
        <div><label>Month</label><select name="bill_month">
          <?php foreach ($MONTHS as $i => $m): ?>
            <option value="<?= $i+1 ?>" <?= $i+1==(int)date('n')?'selected':'' ?>><?= $m ?></option>
          <?php endforeach; ?>
        </select></div>
        <div><label>Year</label><input type="number" name="bill_year" value="<?= (int)date('Y') ?>" required></div>
      </div>
      <div class="form-grid">
        <div><label>Previous Reading</label><input type="number" name="previous_reading" id="prev" min="0" required></div>
        <div><label>Current Reading</label><input type="number" name="current_reading" id="curr" min="0" required></div>
      </div>
      <button class="btn" style="margin-top:12px;width:100%">Save Bill</button>
    </form>
  </div>

  <div class="card"><h2>Live Calculation</h2>
    <div class="grid grid-2">
      <div class="stat blue"><div class="label">Units</div><div class="value" id="uUnits">0</div></div>
      <div class="stat green"><div class="label">Amount</div><div class="value" id="uAmount">₹ 0.00</div></div>
    </div>
    <h3 style="margin-top:16px">Slab Breakdown</h3>
    <table class="slab-table"><thead><tr><th>Units</th><th>Rate</th><th>Subtotal</th></tr></thead>
      <tbody id="breakdown"><tr><td colspan="3" style="color:#64748b">Enter readings to see breakdown</td></tr></tbody>
    </table>
    <p style="font-size:12px;color:#64748b;margin-top:12px">Slabs: 0-50 @ ₹3.50 · 51-150 @ ₹4.00 · 151-250 @ ₹5.20 · 251+ @ ₹6.50</p>
  </div>
</div>

<script>
const SLABS = [{limit:50,rate:3.5},{limit:100,rate:4},{limit:100,rate:5.2},{limit:Infinity,rate:6.5}];
function calc() {
  const p = +document.getElementById('prev').value || 0;
  const c = +document.getElementById('curr').value || 0;
  const u = Math.max(0, c - p);
  let rem = u, total = 0, rows = '';
  for (const s of SLABS) {
    if (rem <= 0) break;
    const take = Math.min(rem, s.limit);
    const sub  = take * s.rate;
    rows += `<tr><td>${take}</td><td>₹${s.rate.toFixed(2)}</td><td>₹${sub.toFixed(2)}</td></tr>`;
    total += sub; rem -= take;
  }
  document.getElementById('uUnits').textContent = u;
  document.getElementById('uAmount').textContent = '₹ ' + total.toFixed(2);
  document.getElementById('breakdown').innerHTML = rows || '<tr><td colspan="3" style="color:#64748b">Enter readings to see breakdown</td></tr>';
}
document.getElementById('prev').addEventListener('input', calc);
document.getElementById('curr').addEventListener('input', calc);
</script>
<?php include 'includes/footer.php'; ?>
