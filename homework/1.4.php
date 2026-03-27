<?php

class Animal6 {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function eat() {
        print("{$this->name} кушает.<br>");
    }

    public function sleep() {
        print("{$this->name} спит.<br>");
    }
}

class Bird extends Animal6 {
    public $wingSpan;

    public function __construct($name, $age, $wingSpan) {
        parent::__construct($name, $age);
        $this->wingSpan = $wingSpan;
    }

    public function fly() {
        print("{$this->name} летит, размах крыльев {$this->wingSpan}м.<br>");
    }

    public function sing() {
        print("{$this->name} поет: чирик-чирик!<br>");
    }
}

class Fish extends Animal6 {
    public $waterType;

    public function __construct($name, $age, $waterType) {
        parent::__construct($name, $age);
        $this->waterType = $waterType;
    }

    public function swim() {
        print("{$this->name} плавает в {$this->waterType} воде.<br>");
    }

    public function dive($depth) {
        print("{$this->name} ныряет на глубину {$depth}м.<br>");
    }
}

class Mammal extends Animal6 {
    public $furColor;

    public function __construct($name, $age, $furColor) {
        parent::__construct($name, $age);
        $this->furColor = $furColor;
    }

    public function run($speed) {
        print("{$this->name} бежит со скоростью {$speed} км/ч.<br>");
    }

    public function giveBirth() {
        print("{$this->name} родил детеныша.<br>");
    }
}

// Тестирование 
$bird = new Bird('Орел', 5, 2.5);
$bird->fly();
$bird->sing();
$bird->eat();

$fish = new Fish('Лосось', 2, 'пресной');
$fish->swim();
$fish->dive(10);
$fish->sleep();

$mammal = new Mammal('Лев', 8, 'золотистой');
$mammal->run(80);
$mammal->giveBirth();
$mammal->eat();

echo "<br>";