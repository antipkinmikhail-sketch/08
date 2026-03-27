<?php

interface Notifier {
    public function send($message);
}

class EmailNotifier implements Notifier {
    public function send($message) {
        print("Отправка email: {$message}<br>");
    }
}

class SMSNotifier implements Notifier {
    public function send($message) {
        print("Отправка SMS: {$message}<br>");
    }
}

// Тестирование
$emailNotifier = new EmailNotifier();
$smsNotifier = new SMSNotifier();

echo "<h3>Testing Notifiers:</h3>";
$emailNotifier->send("Welcome to our service!");
$smsNotifier->send("Your verification code: 123456");

echo "<br><h3>Polymorphism example:</h3>";
$notifiers = [$emailNotifier, $smsNotifier];

foreach ($notifiers as $notifier) {
    $notifier->send("This is a test message");
}

echo "<br><h3>Different message examples:</h3>";
$emailNotifier->send("Order #12345 has been confirmed");
$smsNotifier->send("Your package has been delivered");

echo "<br><h3>Interface check:</h3>";
echo "EmailNotifier implements Notifier: " . 
     ($emailNotifier instanceof Notifier ? "Yes" : "No") . "<br>";
echo "SMSNotifier implements Notifier: " . 
     ($smsNotifier instanceof Notifier ? "Yes" : "No") . "<br>";