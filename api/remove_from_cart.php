<?php
// api/remove_from_cart.php
// Removes ONE item from the cart.
// Expects POST: product_id
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

// ── Auth check ─────────────────────────────────────────────────────────────
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

// ── Input validation ───────────────────────────────────────────────────────
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// ── Delete ─────────────────────────────────────────────────────────────────
$query = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
$stmt  = mysqli_prepare($conn, $query);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ii', $user_id, $product_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
}
exit;
?>
