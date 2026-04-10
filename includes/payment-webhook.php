<?php
require_once 'includes/config.php';

// Get webhook data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    exit('Invalid request');
}

// Log webhook for debugging
file_put_contents('logs/webhook_' . date('Y-m-d') . '.log', 
    date('Y-m-d H:i:s') . " - " . json_encode($input) . "\n", 
    FILE_APPEND
);

// Process based on provider
$provider = $_GET['provider'] ?? '';

switch ($provider) {
    case 'mtn':
        handleMtnWebhook($input);
        break;
    case 'airtel':
        handleAirtelWebhook($input);
        break;
    default:
        http_response_code(400);
        exit('Unknown provider');
}

function handleMtnWebhook($data) {
    global $conn;
    
    // Extract transaction details from MTN webhook [citation:4]
    $transactionRef = $data['externalId'] ?? '';
    $status = $data['status'] ?? '';
    
    if ($transactionRef && $status == 'SUCCESSFUL') {
        // Update transaction status
        $query = "UPDATE payment_transactions SET status = 'completed' WHERE transaction_reference = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $transactionRef);
        mysqli_stmt_execute($stmt);
        
        // Get order_id and update order status
        $query = "SELECT order_id FROM payment_transactions WHERE transaction_reference = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $transactionRef);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $transaction = mysqli_fetch_assoc($result);
        
        if ($transaction) {
            $update = "UPDATE orders SET status = 'processing' WHERE order_id = ?";
            $stmt = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($stmt, 'i', $transaction['order_id']);
            mysqli_stmt_execute($stmt);
        }
    }
    
    http_response_code(200);
    echo 'OK';
}

function handleAirtelWebhook($data) {
    global $conn;
    
    // Extract transaction details from Airtel webhook [citation:3]
    $transactionRef = $data['transaction']['id'] ?? '';
    $status = $data['transaction']['status_code'] ?? '';
    
    if ($transactionRef && $status == 'TS' || $status == 'TS') { // TS = Successful
        // Similar update logic
        $query = "UPDATE payment_transactions SET status = 'completed' WHERE transaction_reference = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $transactionRef);
        mysqli_stmt_execute($stmt);
    }
    
    http_response_code(200);
    echo 'OK';
}
?>