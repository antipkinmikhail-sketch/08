<?php

interface Database {
    public function connect();
    public function query($sql);
}

class MySQLDatabase implements Database {
    private $host;
    private $dbname;
    
    public function __construct($host, $dbname) {
        $this->host = $host;
        $this->dbname = $dbname;
    }
    
    public function connect() {
        echo "Подключение к MySQL: {$this->host}/{$this->dbname}<br>";
    }
    
    public function query($sql) {
        echo "MySQL запрос: {$sql}<br>";
    }
}

class PostgreSQLDatabase implements Database {
    private $host;
    private $dbname;
    
    public function __construct($host, $dbname) {
        $this->host = $host;
        $this->dbname = $dbname;
    }
    
    public function connect() {
        echo "Подключение к PostgreSQL: {$this->host}/{$this->dbname}<br>";
    }
    
    public function query($sql) {
        echo "PostgreSQL запрос: {$sql}<br>";
    }
}

class SQLiteDatabase implements Database {
    private $file;
    
    public function __construct($file) {
        $this->file = $file;
    }
    
    public function connect() {
        echo "Подключение к SQLite: {$this->file}<br>";
    }
    
    public function query($sql) {
        echo "SQLite запрос: {$sql}<br>";
    }
}

// Тестирование
$databases = [
    new MySQLDatabase("localhost", "myapp"),
    new PostgreSQLDatabase("localhost", "myapp"),
    new SQLiteDatabase("database.sqlite")
];

foreach ($databases as $db) {
    $db->connect();
    $db->query("SELECT * FROM users");
    echo "<br>";
}