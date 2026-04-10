<?php
abstract class PaymentGateway {
    protected $conn;
    protected $order_id;
    protected $user_id;
    protected $amount;
    protected $currency = 'UGX';
    
    public function __construct($conn, $order_id, $user_id, $amount) {
        $this->conn = $conn;
        $this->order_id = $order_id;
        $this->user_id = $user_id;
        $this->amount = $amount;
    }
    
    abstract public function processPayment($paymentData);
    abstract public function validatePayment($transactionRef);
    abstract public function getPaymentForm();
    
    protected function generateTransactionReference() {
        return 'TXN_' . strtoupper(uniqid() . '_' . rand(1000, 9999));
    }
    
    protected function saveTransaction($method, $reference, $status, $paymentData = []) {
        $paymentDataJson = json_encode($paymentData);
        $query = "INSERT INTO payment_transactions 
                  (order_id, user_id, payment_method, transaction_reference, amount, currency, status, payment_data) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, 'iissdsss', 
            $this->order_id, 
            $this->user_id, 
            $method, 
            $reference, 
            $this->amount, 
            $this->currency, 
            $status, 
            $paymentDataJson
        );
        
        if (mysqli_stmt_execute($stmt)) {
            return mysqli_insert_id($this->conn);
        }
        return false;
    }
    
    protected function updateOrderStatus($status) {
        $query = "UPDATE orders SET status = ? WHERE order_id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, 'si', $status, $this->order_id);
        return mysqli_stmt_execute($stmt);
    }
}
?>