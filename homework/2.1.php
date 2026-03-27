<?php

class BankAccount {
    private $accountNumber;
    private $balance;

    public function __construct($accountNumber, $balance = 0) {
        $this->accountNumber = $accountNumber;
        $this->balance = $balance;
    }

    // Геттер для номера счета (только для чтения)
    public function getAccountNumber() {
        return $this->accountNumber;
    }

    public function deposit($amount) {
        if($amount > 0) {
            $this->balance += $amount;
            return true;
        }
        return false;
    }

    public function withdraw($amount) {
        if($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        }
        return false;
    }

    public function getBalance() {
        return $this->balance;
    }
    
    // Сеттер для баланса с проверкой (защита от прямого изменения)
    private function setBalance($balance) {
        if($balance >= 0) {
            $this->balance = $balance;
        }
    }
}

// Тестирование
$account = new BankAccount("1234567890", 1000);
echo "Номер счета: " . $account->getAccountNumber() . "\n";
$account->deposit(500);
echo "Баланс после пополнения: " . $account->getBalance() . "\n";
$account->withdraw(200);
echo "Баланс после снятия: " . $account->getBalance() . "\n";