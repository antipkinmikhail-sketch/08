<?php

class Order {
    protected $items = [];
    protected $total = 0;
    
    public function addItem($name, $price) {
        $this->items[] = ['name' => $name, 'price' => $price];
    }
    
    public function calculateTotal() {
        $this->total = 0;
        foreach ($this->items as $item) {
            $this->total += $item['price'];
        }
        return $this->total;
    }
    
    public function getTotal() {
        return $this->total;
    }
}

class OnlineOrder extends Order {
    public function calculateTotal() {
        parent::calculateTotal();
        $discount = $this->total * 0.10;
        $this->total = $this->total - $discount;
        echo "Интернет-заказ: скидка 10% ({$discount} руб.)<br>";
        return $this->total;
    }
}

class StoreOrder extends Order {
    public function calculateTotal() {
        parent::calculateTotal();
        $tax = $this->total * 0.20;
        $this->total = $this->total + $tax;
        echo "Магазинный заказ: налог 20% ({$tax} руб.)<br>";
        return $this->total;
    }
}

class TelephoneOrder extends Order {
    public function calculateTotal() {
        parent::calculateTotal();
        $discount = $this->total * 0.05;
        $delivery = 300;
        $this->total = $this->total - $discount + $delivery;
        echo "Телефонный заказ: скидка 5% ({$discount} руб.), доставка {$delivery} руб.<br>";
        return $this->total;
    }
}

// Тестирование
echo "<h3>Обработка заказов</h3>";

$online = new OnlineOrder();
$online->addItem("Ноутбук", 50000);
$online->addItem("Мышь", 1500);

$store = new StoreOrder();
$store->addItem("Ноутбук", 50000);
$store->addItem("Мышь", 1500);

$telephone = new TelephoneOrder();
$telephone->addItem("Ноутбук", 50000);
$telephone->addItem("Мышь", 1500);

echo "Сумма товаров: 51500 руб.<br><br>";

echo "Интернет-заказ: ";
echo "Итого: " . $online->calculateTotal() . " руб.<br><br>";

echo "Магазинный заказ: ";
echo "Итого: " . $store->calculateTotal() . " руб.<br><br>";

echo "Телефонный заказ: ";
echo "Итого: " . $telephone->calculateTotal() . " руб.<br>";