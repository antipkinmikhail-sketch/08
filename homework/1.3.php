<?php

class Material {
    public $title;
    public $author;
    public $publicationDate;

    public function __construct($title, $author, $publicationDate = null) {
        $this->title = $title;
        $this->author = $author;
        $this->publicationDate = $publicationDate ?: date('Y-m-d');
    }

    public function getInfo() {
        return "«{$this->title}», автор: {$this->author}";
    }
}

class Book extends Material {
    public $pages;
    public $isbn;
    public $publisher;

    public function __construct($title, $author, $pages, $isbn = null, $publisher = null, $publicationDate = null) {
        parent::__construct($title, $author, $publicationDate);
        $this->pages = $pages;
        $this->isbn = $isbn;
        $this->publisher = $publisher;
    }

    public function read($page) {
        if($page <= $this->pages) {
            print("Чтение страницы {$page} из {$this->pages} книги «{$this->title}».<br>");
        } else {
            print("Ошибка: в книге только {$this->pages} страниц.<br>");
        }
    }

    public function getInfo() {
        $info = parent::getInfo();
        $info .= ", {$this->pages} стр.";
        if($this->publisher) {
            $info .= ", изд. {$this->publisher}";
        }
        return $info;
    }
}

class Article extends Material {
    public $journal;
    public $volume;
    public $issue;
    public $doi;

    public function __construct($title, $author, $journal, $volume = null, $issue = null, $doi = null, $publicationDate = null) {
        parent::__construct($title, $author, $publicationDate);
        $this->journal = $journal;
        $this->volume = $volume;
        $this->issue = $issue;
        $this->doi = $doi;
    }

    public function cite() {
        print("Цитирование статьи: {$this->author}. {$this->title}. {$this->journal}.");
        if($this->volume) print(" {$this->volume}");
        if($this->issue) print("({$this->issue})");
        print(" {$this->publicationDate}.<br>");
    }

    public function getInfo() {
        $info = parent::getInfo();
        $info .= ", журнал: {$this->journal}";
        if($this->volume) {
            $info .= ", том {$this->volume}";
        }
        return $info;
    }
}

class Video extends Material {
    public $duration;
    public $resolution;
    public $format;

    public function __construct($title, $author, $duration, $resolution = '1080p', $format = 'MP4', $publicationDate = null) {
        parent::__construct($title, $author, $publicationDate);
        $this->duration = $duration;
        $this->resolution = $resolution;
        $this->format = $format;
    }

    public function play() {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        print("Воспроизведение видео «{$this->title}» ({$minutes}мин {$seconds}сек, {$this->resolution}).<br>");
    }

    public function getInfo() {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return parent::getInfo() . ", длительность: {$minutes}мин {$seconds}сек, {$this->resolution}";
    }
}

// Тестирование 
$book = new Book('Война и мир', 'Лев Толстой', 1300, '978-5-17-118888-5', 'АСТ');
print($book->getInfo() . "<br>");
$book->read(100);

$article = new Article('Искусственный интеллект в образовании', 'А.С. Иванов', 'Наука и образование', 15, 3, '10.1234/ai.2024.001');
print($article->getInfo() . "<br>");
$article->cite();

$video = new Video('Основы программирования на PHP', 'Иван Петров', 3600, '1080p', 'MP4');
print($video->getInfo() . "<br>");
$video->play();

echo "<br>";