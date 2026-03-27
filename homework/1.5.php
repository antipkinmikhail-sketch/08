<?php

class Device {
    public $brand;
    public $model;
    public $price;

    public function __construct($brand, $model, $price = 0) {
        $this->brand = $brand;
        $this->model = $model;
        $this->price = $price;
    }

    public function getInfo() {
        return "{$this->brand} {$this->model}";
    }

    public function turnOn() {
        print("{$this->getInfo()} включен.<br>");
    }
}

class Smartphone extends Device {
    public $operatingSystem;
    public $cameraMP;

    public function __construct($brand, $model, $operatingSystem, $cameraMP, $price = 0) {
        parent::__construct($brand, $model, $price);
        $this->operatingSystem = $operatingSystem;
        $this->cameraMP = $cameraMP;
    }

    public function call($number) {
        print("Звонок на номер {$number} с {$this->getInfo()}.<br>");
    }

    public function takePhoto() {
        print("Фото сделано на камеру {$this->cameraMP}МП.<br>");
    }
}

class Laptop extends Device {
    public $ram;
    public $storage;

    public function __construct($brand, $model, $ram, $storage, $price = 0) {
        parent::__construct($brand, $model, $price);
        $this->ram = $ram;
        $this->storage = $storage;
    }

    public function runProgram($program) {
        print("Запуск {$program} на {$this->getInfo()}.<br>");
    }

    public function getSpecs() {
        print("{$this->getInfo()}: {$this->ram}GB RAM, {$this->storage}GB SSD.<br>");
    }
}

class Tablet extends Device {
    public $screenSize;
    public $hasStylus;

    public function __construct($brand, $model, $screenSize, $hasStylus = false, $price = 0) {
        parent::__construct($brand, $model, $price);
        $this->screenSize = $screenSize;
        $this->hasStylus = $hasStylus;
    }

    public function draw() {
        if($this->hasStylus) {
            print("Рисование стилусом на {$this->getInfo()}.<br>");
        } else {
            print("Рисование пальцем на {$this->getInfo()}.<br>");
        }
    }

    public function readEbook($book) {
        print("Чтение книги '{$book}' на планшете {$this->getInfo()}.<br>");
    }
}

// Тестирование
$smartphone = new Smartphone('Apple', 'iPhone 14', 'iOS', 48);
$smartphone->turnOn();
$smartphone->call('+7-999-123-45-67');
$smartphone->takePhoto();

$laptop = new Laptop('ASUS', 'ROG Zephyrus', 16, 512);
$laptop->runProgram('Visual Studio Code');
$laptop->getSpecs();

$tablet = new Tablet('Samsung', 'Galaxy Tab S8', 11, true);
$tablet->draw();
$tablet->readEbook('Война и мир');

echo "<br>";