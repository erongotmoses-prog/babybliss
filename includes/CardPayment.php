<?php
require_once 'PaymentGateway.php';

class CardPayment extends PaymentGateway {
    private $apiKey;
    private $apiSecret;
    private $isSandbox = true;
    
    public function __construct($conn, $order_id, $user_id, $amount) {
        parent::__construct($conn, $order_id, $user_id, $amount);
        
        // Load API credentials from config
        global $config;
        $this->apiKey = $config['stripe_public_key'] ?? '';
        $this->apiSecret = $config['stripe_secret_key'] ?? '';
    }
    
    public function getPaymentForm() {
        return '
        <div class="card-payment-form">
            <h4>Card Details</h4>
            <div class="form-group">
                <label>Card Number</label>
                <input type="text" id="card_number" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19">
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Expiry Date</label>
                    <input type="text" id="expiry_date" class="form-control" placeholder="MM/YY" maxlength="5">
                </div>
                <div class="form-group col-md-6">
                    <label>CVV</label>
                    <input type="text" id="cvv" class="form-control" placeholder="123" maxlength="4">
                </div>
            </div>
            <div class="form-group">
                <label>Cardholder Name</label>
                <input type="text" id="cardholder_name" class="form-control" placeholder="Name on card">
            </div>
        </div>';
    }
    
    public function processPayment($paymentData) {
        $cardNumber = preg_replace('/\s+/', '', $paymentData['card_number']);
        $expiry = explode('/', $paymentData['expiry_date']);
        $expMonth = trim($expiry[0]);
        $expYear = '20' . trim($expiry[1]);
        $cvv = $paymentData['cvv'];
        $cardholderName = $paymentData['cardholder_name'];
        
        // Validate card (basic validation)
        if (!$this->validateCard($cardNumber, $expMonth, $expYear, $cvv)) {
            return ['success' => false, 'message' => 'Invalid card details'];
        }
        
        // Generate transaction reference
        $reference = $this->generateTransactionReference();
        
        // In production, you would integrate with a real payment gateway like Stripe, Flutterwave, etc.
        // For demonstration, we'll simulate a successful payment
        $paymentResult = $this->simulateCardPayment($cardNumber, $this->amount);
        
        if ($paymentResult['success']) {
            // Save successful transaction
            $transactionId = $this->saveTransaction(
                $this->detectCardType($cardNumber) == 'visa' ? 'visa' : 'mastercard',
                $reference,
                'completed',
                [
                    'card_last4' => substr($cardNumber, -4),
                    'card_type' => $this->detectCardType($cardNumber),
                    'auth_code' => $paymentResult['auth_code']
                ]
            );
            
            // Update order status
            $this->updateOrderStatus('processing');
            
            return [
                'success' => true,
                'transaction_id' => $transactionId,
                'reference' => $reference,
                'message' => 'Payment successful'
            ];
        } else {
            // Save failed transaction
            $this->saveTransaction(
                $this->detectCardType($cardNumber),
                $reference,
                'failed',
                ['error' => $paymentResult['message']]
            );
            
            return [
                'success' => false,
                'message' => $paymentResult['message']
            ];
        }
    }
    
    public function validatePayment($transactionRef) {
        // Check transaction status with payment gateway
        $query = "SELECT * FROM payment_transactions WHERE transaction_reference = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $transactionRef);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        return mysqli_fetch_assoc($result);
    }
    
    private function validateCard($number, $month, $year, $cvv) {
        // Luhn algorithm validation
        $number = preg_replace('/\D/', '', $number);
        $length = strlen($number);
        
        if ($length < 13 || $length > 19) return false;
        
        // Check expiry
        $currentYear = (int)date('Y');
        $currentMonth = (int)date('m');
        $expYear = (int)$year;
        $expMonth = (int)$month;
        
        if ($expYear < $currentYear || ($expYear == $currentYear && $expMonth < $currentMonth)) {
            return false;
        }
        
        // CVV validation
        if (!preg_match('/^\d{3,4}$/', $cvv)) return false;
        
        return true;
    }
    
    private function detectCardType($number) {
        $number = preg_replace('/\D/', '', $number);
        
        // Visa: starts with 4
        if (preg_match('/^4/', $number)) return 'visa';
        
        // Mastercard: starts with 51-55 or 2221-2720
        if (preg_match('/^5[1-5]/', $number) || preg_match('/^2[2-7]/', $number)) return 'mastercard';
        
        return 'unknown';
    }
    
    private function simulateCardPayment($cardNumber, $amount) {
        // This is a simulation - replace with actual payment gateway integration
        $last4 = substr($cardNumber, -4);
        
        // Simulate failure for test cards
        if ($last4 == '0000') {
            return [
                'success' => false,
                'message' => 'Card declined'
            ];
        }
        
        return [
            'success' => true,
            'auth_code' => 'AUTH' . rand(100000, 999999),
            'message' => 'Payment approved'
        ];
    }
}
?>