<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

$reference = isset($_GET['ref']) ? $_GET['ref'] : '';

if ($reference) {
    $query = "SELECT t.*, o.order_number FROM payment_transactions t 
              JOIN orders o ON t.order_id = o.order_id 
              WHERE t.transaction_reference = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 's', $reference);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $transaction = mysqli_fetch_assoc($result);
}
?>

<div style="max-width: 600px; margin: 60px auto; text-align: center; background: white; border: 4px solid var(--primary-green); border-radius: 30px; padding: 40px;">
    <i class="fas fa-check-circle" style="font-size: 80px; color: var(--primary-green); margin-bottom: 20px;"></i>
    <h1>Payment Successful!</h1>
    <p>Your payment has been processed successfully.</p>
    
    <?php if ($transaction): ?>
    <div style="background: #f8f9fa; border-radius: 15px; padding: 20px; margin: 30px 0; text-align: left;">
        <p><strong>Transaction Reference:</strong> <?php echo $transaction['transaction_reference']; ?></p>
        <p><strong>Order Number:</strong> <?php echo $transaction['order_number']; ?></p>
        <p><strong>Amount:</strong> UGX <?php echo number_format($transaction['amount']); ?></p>
        <p><strong>Payment Method:</strong> <?php echo ucwords(str_replace('_', ' ', $transaction['payment_method'])); ?></p>
    </div>
    <?php endif; ?>
    
    <a href="orders.php" class="btn btn-primary">View My Orders</a>
    <a href="shop.php" class="btn btn-success">Continue Shopping</a>
</div>

<?php require_once 'includes/footer.php'; ?>