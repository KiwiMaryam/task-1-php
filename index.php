<?php

class Student {
    // Свойства
    private $name;
    private $age;

    // Конструктор
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    // Методы
    public function getName() {
        return $this->name;
    }

    public function getAge() {
        return $this->age;
    }

    public function introduce() {
        return "Привет, меня зовут " . $this->name . " и мне " . $this->age . " лет.";
    }
}

class Car {
    // Свойства
    private $brand;
    private $model;

    // Конструктор
    public function __construct($brand, $model) {
        $this->brand = $brand;
        $this->model = $model;
    }

    // Методы
    public function getBrand() {
        return $this->brand;
    }

    public function getModel() {
        return $this->model;
    }

    public function start() {
        return "Машина " . $this->brand . " " . $this->model . " завелась.";
    }
}

class Television {
    // Свойства
    private $brand;
    private $size;

    // Конструктор
    public function __construct($brand, $size) {
        $this->brand = $brand;
        $this->size = $size;
    }

    // Методы
    public function getBrand() {
        return $this->brand;
    }

    public function getSize() {
        return $this->size;
    }

    public function turnOn() {
        return "Телевизор " . $this->brand . " с диагональю " . $this->size . " дюймов включен.";
    }
}

// Пример использования классов
$student = new Student("Дмитрий", 20);
echo $student->introduce() . PHP_EOL;

$car = new Car("Toyota", "Camry");
echo $car->start() . PHP_EOL;

$tv = new Television("Sony", 55);
echo $tv->turnOn() . PHP_EOL;

?>