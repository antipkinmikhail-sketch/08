<?php

class SessionManager {
    private $isStarted = false;
    private $sessionKey = 'app_session';
    
    public function __construct() {
        // Настройка безопасных параметров сессии
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        session_name($this->sessionKey);
    }
    
    public function start() {
        if (!$this->isStarted && session_status() === PHP_SESSION_NONE) {
            session_start();
            $this->isStarted = true;
        }
        return $this;
    }
    
    public function setUser($id, $name, $role = 'user') {
        $this->start();
        $_SESSION['user'] = [
            'id' => $id,
            'name' => $name,
            'role' => $role,
            'login_time' => time()
        ];
        return $this;
    }
    
    public function getUser() {
        $this->start();
        return $_SESSION['user'] ?? null;
    }
    
    public function isLoggedIn() {
        $user = $this->getUser();
        return $user !== null && isset($user['id']);
    }
    
    public function isAdmin() {
        $user = $this->getUser();
        return $user && $user['role'] === 'admin';
    }
    
    public function set($key, $value) {
        $this->start();
        $_SESSION[$key] = $value;
        return $this;
    }
    
    public function get($key, $default = null) {
        $this->start();
        return $_SESSION[$key] ?? $default;
    }
    
    public function remove($key) {
        $this->start();
        unset($_SESSION[$key]);
        return $this;
    }
    
    public function logout() {
        $this->start();
        unset($_SESSION['user']);
        return $this;
    }
    
    public function destroy() {
        if ($this->isStarted || session_status() !== PHP_SESSION_NONE) {
            $_SESSION = [];
            session_destroy();
            $this->isStarted = false;
        }
        return $this;
    }
}

// Тестирование

$session = new SessionManager();

$session->setUser(1, 'Иван Петров', 'admin');

if ($session->isLoggedIn()) {
    $user = $session->getUser();
    echo "Привет, {$user['name']}!\n";
    echo "Роль: {$user['role']}\n";
}

if ($session->isAdmin()) {
    echo "Доступ к админ-панели разрешен\n";
}

$session->set('theme', 'dark')
        ->set('language', 'ru');

echo "Тема: " . $session->get('theme') . "\n";
echo "Язык: " . $session->get('language', 'en') . "\n";

$session->logout();

if (!$session->isLoggedIn()) {
    echo "Пользователь вышел из системы\n";
}