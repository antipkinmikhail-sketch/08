<?php

class Counter {
    private $count;
    private $minValue;
    private $maxValue;
    
    public function __construct($initialCount = 0, $minValue = null, $maxValue = null) {
        $this->count = max(0, $initialCount);
        $this->minValue = $minValue;
        $this->maxValue = $maxValue;
    }
    
    public function increment() {
        if($this->maxValue !== null && $this->count >= $this->maxValue) {
            throw new Exception("Достигнут максимальный лимит: {$this->maxValue}");
        }
        
        $this->count++;
        return $this->count;
    }
    
    public function decrement() {
        if($this->count <= 0) {
            throw new Exception("Счетчик не может быть меньше 0");
        }
        
        if($this->minValue !== null && $this->count <= $this->minValue) {
            throw new Exception("Достигнут минимальный лимит: {$this->minValue}");
        }
        
        $this->count--;
        return $this->count;
    }
    
    public function getCount() {
        return $this->count;
    }
    
    public function reset() {
        $this->count = 0;
        return $this->count;
    }
    
    public function setCount($value) {
        if($value < 0) {
            throw new Exception("Значение не может быть отрицательным");
        }
        
        if(($this->minValue !== null && $value < $this->minValue) || 
           ($this->maxValue !== null && $value > $this->maxValue)) {
            throw new Exception("Значение выходит за допустимые пределы");
        }
        
        $this->count = $value;
        return true;
    }
}

// Тестирование
try {
    $counter = new Counter(5, 0, 10);
    
    echo "Текущее значение: " . $counter->getCount() . "\n";
    
    $counter->increment();
    echo "После increment: " . $counter->getCount() . "\n";
    
    $counter->decrement();
    $counter->decrement();
    echo "После двух decrement: " . $counter->getCount() . "\n";
    
    // Попытка уменьшить ниже нуля
    for($i = 0; $i < 10; $i++) {
        $counter->decrement();
        echo "Значение: " . $counter->getCount() . "\n";
    }
    
} catch(Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}