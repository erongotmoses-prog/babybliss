<?php
require_once 'PaymentGateway.php';

class CashOnDelivery extends PaymentGateway {
    
    public function getPaymentForm() {
        return '
        <div class="cash-on-delivery-form">
            <div class="alert alert-success">
                <i class="fas fa-truck"></i>
                <h5>Cash on Delivery</h5>
                <p>Pay when you receive your order. Our delivery agent will collect payment upon delivery.</p>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" id="cod_terms" required>
                    I understand that I need to have the exact amount ready upon delivery
                </label>
            </div>
        </div>';
    }
    
    public function processPayment($paymentData) {
        // Generate transaction reference
        $reference = $this->generateTransactionReference();
        
        // Save COD transaction
        $transactionId = $this->saveTransaction(
            'cash_on_delivery',
            $reference,
            'pending',
            ['delivery_fee' => $this->getDeliveryFee()]
        );
        
        // Update order status
        $this->updateOrderStatus('pending_cod');
        
        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'reference' => $reference,
            'message' => 'Order placed successfully. Pay upon delivery.'
        ];
    }
    
    public function validatePayment($transactionRef) {
        $query = "SELECT * FROM payment_transactions WHERE transaction_reference = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $transactionRef);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        return mysqli_fetch_assoc($result);
    }
    
    private function getDeliveryFee() {
        // Calculate delivery fee based on location or order amount
        return ($this->amount > 100000) ? 0 : 10000;
    }
}
?>