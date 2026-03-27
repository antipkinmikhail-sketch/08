<?php

class Document {
    protected $name;
    
    public function __construct($name) {
        $this->name = $name;
    }
    
    public function save() {
        echo "Сохранение документа {$this->name}<br>";
    }
}

class PDFDocument extends Document {
    public function save() {
        echo "Сохранение PDF документа: {$this->name}.pdf<br>";
    }
}

class WordDocument extends Document {
    public function save() {
        echo "Сохранение Word документа: {$this->name}.docx<br>";
    }
}

class ExcelDocument extends Document {
    public function save() {
        echo "Сохранение Excel документа: {$this->name}.xlsx<br>";
    }
}

// Тестирование
$docs = [
    new PDFDocument("Отчет"),
    new WordDocument("Договор"),
    new ExcelDocument("Таблица")
];

foreach ($docs as $doc) {
    $doc->save();
}