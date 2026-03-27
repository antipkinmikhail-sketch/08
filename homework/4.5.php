<?php

trait Authenticatable {
    private $isLoggedIn = false;
    private $currentUser = null;
    
    public function login($username, $password) {
        // Простая проверка (в реальном проекте проверяли бы БД)
        if ($username === "admin" && $password === "123456") {
            $this->isLoggedIn = true;
            $this->currentUser = $username;
            echo "✅ Авторизация успешна! Добро пожаловать, {$username}<br>";
            return true;
        } else {
            echo "❌ Ошибка авторизации. Неверный логин или пароль<br>";
            return false;
        }
    }
    
    public function logout() {
        if ($this->isLoggedIn) {
            echo "👋 Пользователь {$this->currentUser} вышел из системы<br>";
            $this->isLoggedIn = false;
            $this->currentUser = null;
        } else {
            echo "⚠️ Вы не авторизованы<br>";
        }
    }
    
    public function isLoggedIn() {
        return $this->isLoggedIn;
    }
    
    public function getCurrentUser() {
        return $this->currentUser;
    }
}

class User {
    use Authenticatable;
    
    private $name;
    
    public function __construct($name) {
        $this->name = $name;
    }
    
    public function getProfile() {
        if ($this->isLoggedIn()) {
            echo "👤 Профиль пользователя: {$this->name}<br>";
            echo "Статус: Активен<br>";
        } else {
            echo "🔒 Доступ запрещен. Войдите в систему<br>";
        }
    }
}

// Тестирования
echo "<h3>Авторизация пользователей</h3>";

$user = new User("Иван Петров");

echo "<strong>Попытка просмотра профиля без авторизации:</strong><br>";
$user->getProfile();

echo "<br><strong>Попытка выхода без авторизации:</strong><br>";
$user->logout();

echo "<br><strong>Попытка входа с неверными данными:</strong><br>";
$user->login("user", "wrongpass");

echo "<br><strong>Попытка входа с верными данными:</strong><br>";
$user->login("admin", "123456");

echo "<br><strong>Просмотр профиля после авторизации:</strong><br>";
$user->getProfile();

echo "<br><strong>Выход из системы:</strong><br>";
$user->logout();

echo "<br><strong>Просмотр профиля после выхода:</strong><br>";
$user->getProfile();