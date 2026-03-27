<?php

class User {
    private $username;
    private $password;
    private $createdAt;
    
    public function __construct($username, $password = null) {
        $this->username = $username;
        $this->createdAt = date('Y-m-d H:i:s');
        
        if($password !== null) {
            $this->setPassword($password);
        }
    }
    
    public function setPassword($password) {
        // Проверка сложности пароля
        if(strlen($password) < 6) {
            throw new Exception("Пароль должен содержать минимум 6 символов");
        }
        
        $this->password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        return true;
    }
    
    public function checkPassword($password) {
        if($this->password === null) {
            throw new Exception("Пароль не установлен");
        }
        
        return password_verify($password, $this->password);
    }
    
    public function getUsername() {
        return $this->username;
    }
    
    public function hasPassword() {
        return $this->password !== null;
    }
}

// Тестирование
try {
    $user = new User("john_doe");
    $user->setPassword("securePassword123");
    
    echo "Имя пользователя: " . $user->getUsername() . "\n";
    echo "Проверка правильного пароля: " . ($user->checkPassword("securePassword123") ? "Успешно" : "Ошибка") . "\n";
    echo "Проверка неправильного пароля: " . ($user->checkPassword("wrong") ? "Успешно" : "Ошибка") . "\n";
    
} catch(Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}