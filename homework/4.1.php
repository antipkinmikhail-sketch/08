<?php

trait Logger {
    public function log($message) {
        echo "[" . date("H:i:s") . "] Лог: {$message}<br>";
    }
}

class User {
    use Logger;
    
    public function __construct() {
    }
    
    public function createUser($name) {
        $this->log("Пользователь {$name} создан.");
    }
    
    public function updateUser($name, $newName) {
        $this->log("Пользователь {$name} обновлен на {$newName}.");
    }
    
    public function deleteUser($name) {
        $this->log("Пользователь {$name} удален.");
    }
}

class Order {
    use Logger;
    
    public function __construct() {
    }
    
    public function createOrder($id, $amount) {
        $this->log("Заказ #{$id} создан на сумму {$amount} руб.");
    }
    
    public function updateOrder($id, $status) {
        $this->log("Заказ #{$id} обновлен. Статус: {$status}");
    }
}

class Product {
    use Logger;
    
    public function __construct() {
    }
    
    public function createProduct($name, $price) {
        $this->log("Товар '{$name}' создан. Цена: {$price} руб.");
    }
    
    public function updatePrice($name, $oldPrice, $newPrice) {
        $this->log("Товар '{$name}' изменена цена: {$oldPrice} руб. → {$newPrice} руб.");
    }
}

// Тестирования
echo "<h3>Логирование действий</h3>";

$user = new User(); 
$user->createUser("Иван");
$user->updateUser("Иван", "Иван Петров");
$user->deleteUser("Иван Петров");

echo "<br>";

$order = new Order();
$order->createOrder(1001, 5000);
$order->updateOrder(1001, "Оплачен");

echo "<br>";

$product = new Product();
$product->createProduct("Ноутбук", 45000);
$product->updatePrice("Ноутбук", 45000, 42990);