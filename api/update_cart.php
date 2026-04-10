<?php
// api/update_cart.php
// Updates the quantity of ONE item in the cart.
// Expects POST: product_id, quantity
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
$quantity   = isset($_POST['quantity'])   ? (int)$_POST['quantity']   : 0;

if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// ── Upsert: update if exists, insert if not ────────────────────────────────
$query = "INSERT INTO cart (user_id, product_id, quantity)
          VALUES (?, ?, ?)
          ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'iii', $user_id, $product_id, $quantity);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
}
exit;
?>
