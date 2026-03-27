<?php

trait Timestampable {
    private $createdAt;
    private $updatedAt;
    
    public function setCreatedAt($date = null) {
        if ($date === null) {
            $this->createdAt = date("Y-m-d H:i:s");
        } else {
            $this->createdAt = $date;
        }
    }
    
    public function setUpdatedAt($date = null) {
        if ($date === null) {
            $this->updatedAt = date("Y-m-d H:i:s");
        } else {
            $this->updatedAt = $date;
        }
    }
    
    public function getCreatedAt() {
        return $this->createdAt;
    }
    
    public function getUpdatedAt() {
        return $this->updatedAt;
    }
    
    public function updateTimestamp() {
        $this->updatedAt = date("Y-m-d H:i:s");
    }
}

class Post {
    use Timestampable;
    
    private $title;
    private $content;
    
    public function __construct($title, $content) {
        $this->title = $title;
        $this->content = $content;
        $this->setCreatedAt();
        $this->setUpdatedAt();
    }
    
    public function updateContent($newContent) {
        $this->content = $newContent;
        $this->updateTimestamp();
        echo "Пост обновлен<br>";
    }
    
    public function getInfo() {
        echo "Заголовок: {$this->title}<br>";
        echo "Создан: {$this->getCreatedAt()}<br>";
        echo "Обновлен: {$this->getUpdatedAt()}<br><br>";
    }
}

class Comment {
    use Timestampable;
    
    private $author;
    private $text;
    
    public function __construct($author, $text) {
        $this->author = $author;
        $this->text = $text;
        $this->setCreatedAt();
        $this->setUpdatedAt();
    }
    
    public function updateText($newText) {
        $this->text = $newText;
        $this->updateTimestamp();
        echo "Комментарий обновлен<br>";
    }
    
    public function getInfo() {
        echo "Автор: {$this->author}<br>";
        echo "Текст: {$this->text}<br>";
        echo "Создан: {$this->getCreatedAt()}<br>";
        echo "Обновлен: {$this->getUpdatedAt()}<br><br>";
    }
}

// Тестирования
echo "<h3>Временные метки</h3>";

$post = new Post("Мой первый пост", "Привет, мир!");
$post->getInfo();

sleep(2); // Пауза 2 секунды
$post->updateContent("Привет, мир! Это обновленный пост.");
$post->getInfo();

$comment = new Comment("Иван", "Отличный пост!");
$comment->getInfo();

sleep(2);
$comment->updateText("Отличный пост! Спасибо автору.");
$comment->getInfo();