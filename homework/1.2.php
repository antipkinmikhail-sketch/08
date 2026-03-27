<?php

class Employee {
    public $name;
    public $salary;
    public $hireDate;

    public function __construct($name, $salary, $hireDate = null) {
        $this->name = $name;
        $this->salary = $salary;
        $this->hireDate = $hireDate ?: date('Y-m-d');
    }

    public function work() {
        print("{$this->name} выполняет общие рабочие обязанности.<br>");
    }

    public function getInfo() {
        return "{$this->name}, зарплата: {$this->salary} руб.";
    }
}

class Manager extends Employee {
    public $department;
    public $teamSize;

    public function __construct($name, $salary, $department, $teamSize = 0, $hireDate = null) {
        parent::__construct($name, $salary, $hireDate);
        $this->department = $department;
        $this->teamSize = $teamSize;
    }

    public function manageTeam() {
        print("{$this->name} управляет командой из {$this->teamSize} человек в отделе {$this->department}.<br>");
    }

    public function assignTask($employee, $task) {
        print("Менеджер {$this->name} назначил задачу '{$task}' сотруднику {$employee}.<br>");
    }
}

class Developer extends Employee {
    public $programmingLanguages = [];
    public $experience;

    public function __construct($name, $salary, $experience, $hireDate = null) {
        parent::__construct($name, $salary, $hireDate);
        $this->experience = $experience;
    }

    public function addLanguage($language) {
        $this->programmingLanguages[] = $language;
    }

    public function writeCode() {
        $languages = implode(', ', $this->programmingLanguages);
        print("Разработчик {$this->name} пишет код на языках: {$languages}.<br>");
    }

    public function debug($issue) {
        print("Разработчик {$this->name} исправляет ошибку: {$issue}.<br>");
    }
}

class Designer extends Employee {
    public $specialization;
    public $tools = [];

    public function __construct($name, $salary, $specialization, $hireDate = null) {
        parent::__construct($name, $salary, $hireDate);
        $this->specialization = $specialization;
        $this->tools = ['Photoshop', 'Illustrator'];
    }

    public function addTool($tool) {
        $this->tools[] = $tool;
    }

    public function design($item) {
        $toolsList = implode(', ', $this->tools);
        print("Дизайнер {$this->name} создает {$this->specialization} дизайн для '{$item}' используя: {$toolsList}.<br>");
    }

    public function createPrototype($project) {
        print("Создан прототип для проекта '{$project}' ({$this->specialization} дизайн).<br>");
    }
}

// Тестирование
$manager = new Manager('Иван Петров', 80000, 'IT', 5);
$manager->manageTeam();
$manager->assignTask('Алексей', 'разработать API');

$developer = new Developer('Алексей Сидоров', 70000, 3);
$developer->addLanguage('PHP');
$developer->addLanguage('JavaScript');
$developer->writeCode();
$developer->debug('баг в авторизации');

$designer = new Designer('Мария Иванова', 60000, 'UI/UX');
$designer->addTool('Figma');
$designer->design('главная страница');
$designer->createPrototype('интернет-магазин');

echo "<br>";