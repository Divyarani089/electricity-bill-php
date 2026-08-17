<?php
require_once __DIR__ . '/config.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function redirect($url) { header("Location: $url"); exit; }

function is_logged_in() { return !empty($_SESSION['user_id']); }
function is_admin() { return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin'; }

function require_login() {
    if (!is_logged_in()) redirect('login.php');
}
function require_admin() {
    require_login();
    if (!is_admin()) redirect('dashboard.php');
}

function current_user() {
    global $mysqli;
    if (!is_logged_in()) return null;
    $stmt = $mysqli->prepare('SELECT id, full_name, email, mobile, address, role FROM users WHERE id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Slab-based bill calculation
// 0-50: ₹3.50, 51-150: ₹4.00, 151-250: ₹5.20, 251+: ₹6.50
function calculate_bill($units) {
    $units = (int)$units;
    $slabs = [
        ['limit' => 50,  'rate' => 3.50],
        ['limit' => 100, 'rate' => 4.00],   // 51-150 => 100 units in this band
        ['limit' => 100, 'rate' => 5.20],   // 151-250 => 100 units
        ['limit' => PHP_INT_MAX, 'rate' => 6.50],
    ];
    $remaining = $units;
    $total = 0;
    $breakdown = [];
    foreach ($slabs as $s) {
        if ($remaining <= 0) break;
        $take = min($remaining, $s['limit']);
        $sub  = $take * $s['rate'];
        $breakdown[] = ['units' => $take, 'rate' => $s['rate'], 'subtotal' => $sub];
        $total += $sub;
        $remaining -= $take;
    }
    return ['amount' => round($total, 2), 'breakdown' => $breakdown];
}

function format_inr($n) {
    return CURRENCY . ' ' . number_format((float)$n, 2);
}

function months() {
    return ['January','February','March','April','May','June',
            'July','August','September','October','November','December'];
}

function flash($k, $v = null) {
    if ($v === null) {
        $x = $_SESSION['flash'][$k] ?? null;
        unset($_SESSION['flash'][$k]);
        return $x;
    }
    $_SESSION['flash'][$k] = $v;
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check() {
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
        die('Invalid CSRF token');
    }
}
