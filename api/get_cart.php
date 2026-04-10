<?php
// api/get_cart.php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login required', 'cart' => []]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// CORRECT column names confirmed from DESCRIBE:
// products → product_id (PK), product_name, price, image_url, sku
// cart     → user_id, product_id, quantity
$stmt = mysqli_prepare($conn,
    "SELECT
         c.product_id                                AS id,
         p.product_name                             AS name,
         p.price,
         COALESCE(p.image_url, 'placeholder.jpg')   AS image,
         p.sku,
         c.quantity
     FROM cart c
     INNER JOIN products p ON c.product_id = p.product_id
     WHERE c.user_id = ?
       AND p.product_name IS NOT NULL
       AND p.product_name != ''
       AND p.price        IS NOT NULL"
);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'DB error: ' . mysqli_error($conn), 'cart' => []]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cart = [];
while ($row = mysqli_fetch_assoc($result)) {
    $cart[] = [
        'id'       => (int)$row['id'],
        'name'     => $row['name'],
        'price'    => (float)$row['price'],
        'quantity' => (int)$row['quantity'],
        'image'    => $row['image'],
        'sku'      => $row['sku'] ?: 'N/A'
    ];
}

mysqli_stmt_close($stmt);
while (ob_get_level()) ob_end_clean();

echo json_encode(['success' => true, 'cart' => $cart]);
exit;
?>
