<?php

class Thermostat {
    private $temperature;
    private $minTemperature;
    private $maxTemperature;
    
    public function __construct($minTemperature = -50, $maxTemperature = 50) {
        $this->minTemperature = $minTemperature;
        $this->maxTemperature = $maxTemperature;
        $this->temperature = 20; 
    }
    
    public function setTemperature($temperature) {
        if($temperature < $this->minTemperature || $temperature > $this->maxTemperature) {
            throw new Exception("Температура должна быть в диапазоне от {$this->minTemperature} до {$this->maxTemperature} градусов");
        }
        
        $this->temperature = $temperature;
        return true;
    }
    
    public function getTemperature() {
        return $this->temperature;
    }
    
    public function getTemperatureFahrenheit() {
        return ($this->temperature * 9/5) + 32;
    }
    
    public function getTemperatureRange() {
        return [
            'min' => $this->minTemperature,
            'max' => $this->maxTemperature
        ];
    }
}

// Тестирование
try {
    $thermostat = new Thermostat(10, 30);
    
    echo "Диапазон: " . $thermostat->getTemperatureRange()['min'] . " - " . $thermostat->getTemperatureRange()['max'] . "\n";
    
    $thermostat->setTemperature(25);
    echo "Температура: " . $thermostat->getTemperature() . "°C\n";
    echo "Температура в Фаренгейтах: " . $thermostat->getTemperatureFahrenheit() . "°F\n";
    
    // Попытка установить недопустимую температуру
    $thermostat->setTemperature(35); // Вызовет исключение
    
} catch(Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}