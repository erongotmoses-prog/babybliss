<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

require_once 'includes/payments/CardPayment.php';
require_once 'includes/payments/MobileMoneyPayment.php';
require_once 'includes/payments/CashOnDelivery.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Get order details
$order_query = "SELECT * FROM orders WHERE order_id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $order_query);
mysqli_stmt_bind_param($stmt, 'ii', $order_id, $user_id);
mysqli_stmt_execute($stmt);
$order_result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    header('Location: cart.php');
    exit;
}

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'];
    $result = ['success' => false];
    
    switch ($payment_method) {
        case 'visa':
        case 'mastercard':
            $payment = new CardPayment($conn, $order_id, $user_id, $order['total_amount']);
            $result = $payment->processPayment($_POST);
            break;
            
        case 'mtn_momo':
            $payment = new MobileMoneyPayment($conn, $order_id, $user_id, $order['total_amount'], 'mtn');
            $result = $payment->processPayment($_POST);
            break;
            
        case 'airtel_money':
            $payment = new MobileMoneyPayment($conn, $order_id, $user_id, $order['total_amount'], 'airtel');
            $result = $payment->processPayment($_POST);
            break;
            
        case 'cash_on_delivery':
            $payment = new CashOnDelivery($conn, $order_id, $user_id, $order['total_amount']);
            $result = $payment->processPayment($_POST);
            break;
    }
    
    if ($result['success']) {
        if ($payment_method == 'cash_on_delivery') {
            header('Location: order-confirmation.php?id=' . $order_id);
        } else {
            // Redirect to payment processing page or show success
            header('Location: payment-processing.php?ref=' . $result['reference']);
        }
        exit;
    } else {
        $error = $result['message'];
    }
}

// Get available payment methods
$methods_query = "SELECT * FROM payment_methods WHERE is_active = 1 ORDER BY sort_order";
$methods_result = mysqli_query($conn, $methods_query);
?>

<div class="payment-container" style="max-width: 800px; margin: 40px auto; padding: 20px;">
    <h2>Payment Method</h2>
    <p>Order #<?php echo $order['order_number']; ?> - Total: UGX <?php echo number_format($order['total_amount']); ?></p>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" id="payment-form">
        <div class="payment-methods" style="margin-bottom: 30px;">
            <?php while ($method = mysqli_fetch_assoc($methods_result)): ?>
            <div class="payment-method" style="border: 2px solid #ddd; border-radius: 10px; margin-bottom: 15px; padding: 15px;">
                <label style="display: flex; align-items: center; gap: 15px; cursor: pointer;">
                    <input type="radio" name="payment_method" value="<?php echo $method['method_code']; ?>" 
                           required onchange="showPaymentForm('<?php echo $method['method_code']; ?>')">
                    <img src="assets/images/payments/<?php echo $method['method_code']; ?>.png" 
                         alt="<?php echo $method['method_name']; ?>" style="height: 40px;">
                    <span><?php echo $method['method_name']; ?></span>
                </label>
                
                <!-- Dynamic payment forms will be loaded here -->
                <div id="form-<?php echo $method['method_code']; ?>" class="payment-form" style="display: none; margin-top: 20px;"></div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <button type="submit" class="btn btn-success btn-lg btn-block">Complete Payment</button>
    </form>
</div>

<script>
function showPaymentForm(method) {
    // Hide all forms
    document.querySelectorAll('.payment-form').forEach(form => form.style.display = 'none');
    
    // Show selected form
    const formContainer = document.getElementById('form-' + method);
    
    // Load form content based on method
    let formHtml = '';
    switch(method) {
        case 'visa':
        case 'mastercard':
            formHtml = `<?php 
                $card = new CardPayment($conn, 0, 0, 0);
                echo addslashes($card->getPaymentForm());
            ?>`;
            break;
        case 'mtn_momo':
        case 'airtel_money':
            const network = method == 'mtn_momo' ? 'mtn' : 'airtel';
            formHtml = `<?php 
                $momo = new MobileMoneyPayment($conn, 0, 0, 0, 'mtn');
                echo addslashes($momo->getPaymentForm());
            ?>`.replace('mtn', network);
            break;
        case 'cash_on_delivery':
            formHtml = `<?php 
                $cod = new CashOnDelivery($conn, 0, 0, 0);
                echo addslashes($cod->getPaymentForm());
            ?>`;
            break;
    }
    
    formContainer.innerHTML = formHtml;
    formContainer.style.display = 'block';
}
</script>

<?php require_once 'includes/footer.php'; ?>