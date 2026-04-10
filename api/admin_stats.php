<?php
// api/admin_stats.php
// Returns basic public stats shown on the admin login page
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

$products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"))['c'] ?? 0;
$orders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders"))['c']   ?? 0;
$users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c']    ?? 0;

echo json_encode([
    'products' => (int)$products,
    'orders'   => (int)$orders,
    'users'    => (int)$users,
]);
exit;
?>
