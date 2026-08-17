<?php
require_once 'includes/functions.php';
require_login();
$id  = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
$sql = is_admin() ? "DELETE FROM bills WHERE id=?" : "DELETE FROM bills WHERE id=? AND user_id=$uid";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
flash('success', 'Bill deleted');
redirect('history.php');
