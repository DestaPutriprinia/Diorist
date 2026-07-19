<?php
// classes/PaymentAdapter.php

// Target Interface
interface PaymentProcessor {
    public function processPayment($amount, $orderId);
    public function getPaymentStatus($transactionId);
}

// Existing Bank Payment System
class BankPaymentSystem {
    public function transfer($amount, $accountNumber) {
        return [
            'status' => 'success',
            'transaction_id' => 'BANK-' . uniqid(),
            'message' => 'Bank transfer initiated'
        ];
    }
    
    public function checkStatus($transactionId) {
        return ['status' => 'completed', 'transaction_id' => $transactionId];
    }
}

// Existing Credit Card Payment System
class CreditCardPaymentSystem {
    public function charge($cardNumber, $amount) {
        return [
            'status' => 'approved',
            'transaction_id' => 'CC-' . uniqid(),
            'message' => 'Card charged successfully'
        ];
    }
    
    public function verify($transactionId) {
        return ['status' => 'verified', 'transaction_id' => $transactionId];
    }
}

// Existing E-Wallet Payment System
class EWalletPaymentSystem {
    public function pay($walletId, $amount) {
        return [
            'status' => 'paid',
            'transaction_id' => 'EW-' . uniqid(),
            'message' => 'E-wallet payment successful'
        ];
    }
}

// Adapters
class BankAdapter implements PaymentProcessor {
    private $bankSystem;
    
    public function __construct() {
        $this->bankSystem = new BankPaymentSystem();
    }
    
    public function processPayment($amount, $orderId) {
        $accountNumber = 'DIOR-' . $orderId;
        return $this->bankSystem->transfer($amount, $accountNumber);
    }
    
    public function getPaymentStatus($transactionId) {
        return $this->bankSystem->checkStatus($transactionId);
    }
}

class CreditCardAdapter implements PaymentProcessor {
    private $ccSystem;
    
    public function __construct() {
        $this->ccSystem = new CreditCardPaymentSystem();
    }
    
    public function processPayment($amount, $orderId) {
        $cardNumber = '4111-1111-1111-' . str_pad($orderId, 4, '0', STR_PAD_LEFT);
        return $this->ccSystem->charge($cardNumber, $amount);
    }
    
    public function getPaymentStatus($transactionId) {
        return $this->ccSystem->verify($transactionId);
    }
}

class EWalletAdapter implements PaymentProcessor {
    private $ewalletSystem;
    
    public function __construct() {
        $this->ewalletSystem = new EWalletPaymentSystem();
    }
    
    public function processPayment($amount, $orderId) {
        $walletId = 'WALLET-' . $orderId;
        return $this->ewalletSystem->pay($walletId, $amount);
    }
    
    public function getPaymentStatus($transactionId) {
        // Simulasi
        return ['status' => 'completed', 'transaction_id' => $transactionId];
    }
}

// Payment Factory
class PaymentAdapterFactory {
    public static function create($method) {
        switch ($method) {
            case 'bank_transfer':
                return new BankAdapter();
            case 'credit_card':
                return new CreditCardAdapter();
            case 'e_wallet':
                return new EWalletAdapter();
            default:
                throw new Exception("Payment method not supported");
        }
    }
}
?>