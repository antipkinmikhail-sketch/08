<?php

class Payment {
    protected $amount;
    
    public function __construct($amount) {
        $this->amount = $amount;
    }
    
    public function process() {
        echo "Оплата на сумму {$this->amount} руб.<br>";
    }
}

class CreditCardPayment extends Payment {
    public function process() {
        echo "Оплата картой: {$this->amount} руб. Списано со счета карты.<br>";
    }
}

class PayPalPayment extends Payment {
    public function process() {
        echo "Оплата PayPal: {$this->amount} руб. Средства списаны с PayPal кошелька.<br>";
    }
}

class BankTransferPayment extends Payment {
    public function process() {
        echo "Банковский перевод: {$this->amount} руб. Ожидается зачисление в течение 3 дней.<br>";
    }
}

$payments = [
    new CreditCardPayment(1500),
    new PayPalPayment(800),
    new BankTransferPayment(5000)
];

foreach ($payments as $payment) {
    $payment->process();
}