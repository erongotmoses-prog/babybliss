<?php
// api/get_cart_count.php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'count' => 0]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// cart table confirmed columns: user_id, product_id, quantity
$stmt = mysqli_prepare($conn,
    "SELECT COALESCE(SUM(quantity), 0) AS total FROM cart WHERE user_id = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

echo json_encode(['success' => true, 'count' => (int)$row['total']]);
exit;
?>
