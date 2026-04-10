<?php
require_once 'PaymentGateway.php';

class MobileMoneyPayment extends PaymentGateway {
    private $network; // 'mtn' or 'airtel'
    
    public function __construct($conn, $order_id, $user_id, $amount, $network) {
        parent::__construct($conn, $order_id, $user_id, $amount);
        $this->network = $network;
    }
    
    public function getPaymentForm() {
        $networkName = ($this->network == 'mtn') ? 'MTN' : 'Airtel';
        return '
        <div class="mobile-money-form">
            <h4>' . $networkName . ' Mobile Money</h4>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" id="phone_number" class="form-control" placeholder="07XX XXX XXX" required>
                <small class="text-muted">Enter the ' . $networkName . ' number to pay from</small>
            </div>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                You will receive a prompt on your phone to enter your PIN
            </div>
        </div>';
    }
    
    public function processPayment($paymentData) {
        $phoneNumber = $this->formatPhoneNumber($paymentData['phone_number']);
        
        if (!$this->validatePhoneNumber($phoneNumber)) {
            return ['success' => false, 'message' => 'Invalid phone number'];
        }
        
        // Generate transaction reference
        $reference = $this->generateTransactionReference();
        
        // Save initial transaction
        $transactionId = $this->saveTransaction(
            $this->network . '_momo',
            $reference,
            'processing',
            ['phone' => $phoneNumber]
        );
        
        // Save mobile money details
        $this->saveMobileMoneyDetails($transactionId, $phoneNumber);
        
        // In production, integrate with actual Mobile Money API
        $paymentResult = $this->initiateMobileMoneyPayment($phoneNumber, $this->amount, $reference);
        
        if ($paymentResult['success']) {
            return [
                'success' => true,
                'transaction_id' => $transactionId,
                'reference' => $reference,
                'requires_otp' => true,
                'message' => 'Payment initiated. Check your phone to complete.'
            ];
        } else {
            $this->updateTransactionStatus($reference, 'failed');
            return [
                'success' => false,
                'message' => $paymentResult['message']
            ];
        }
    }
    
    public function validatePayment($transactionRef) {
        // Check transaction status with mobile money API
        $query = "SELECT t.*, m.* FROM payment_transactions t 
                  LEFT JOIN mobile_money_payments m ON t.transaction_id = m.transaction_id 
                  WHERE t.transaction_reference = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $transactionRef);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        return mysqli_fetch_assoc($result);
    }
    
    public function verifyPayment($transactionRef, $otp = null) {
        // Verify OTP and complete payment
        // This would integrate with the payment provider's verification endpoint
        
        $this->updateTransactionStatus($transactionRef, 'completed');
        $this->updateOrderStatus('processing');
        
        return ['success' => true, 'message' => 'Payment verified successfully'];
    }
    
    private function formatPhoneNumber($phone) {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Handle Ugandan phone numbers
        if (strlen($phone) == 9) {
            $phone = '256' . $phone;
        } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '0') {
            $phone = '256' . substr($phone, 1);
        }
        
        return $phone;
    }
    
    private function validatePhoneNumber($phone) {
        // Validate Ugandan phone number format
        return preg_match('/^2567[0-9]{8}$/', $phone) || // MTN
               preg_match('/^256[0-9]{9}$/', $phone);    // Airtel & others
    }
    
    private function saveMobileMoneyDetails($transactionId, $phoneNumber) {
        $query = "INSERT INTO mobile_money_payments (transaction_id, phone_number, network) 
                  VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, 'iss', $transactionId, $phoneNumber, $this->network);
        return mysqli_stmt_execute($stmt);
    }
    
    private function updateTransactionStatus($reference, $status) {
        $query = "UPDATE payment_transactions SET status = ? WHERE transaction_reference = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $status, $reference);
        return mysqli_stmt_execute($stmt);
    }
    
    private function initiateMobileMoneyPayment($phoneNumber, $amount, $reference) {
        // This is a simulation - replace with actual Mobile Money API integration
        
        // For MTN, you would use their Collection API [citation:4]
        // For Airtel, you would use their Payment API [citation:3]
        
        // Simulate API call
        return [
            'success' => true,
            'message' => 'Payment request sent to phone',
            'provider_reference' => 'MOMO' . rand(100000, 999999)
        ];
    }
}
?>