<?php 
class Car {
    private static $cars = [];

    private $_make;
    private $_model;

    public function __construct($make, $model) {
        $this->_make = $make;
        $this->_model = $model;

        self::$cars[] = $this;
    }

    public static function getCars() {
        return self::$cars;
    }

    public function getMake() {
        return $this->_make;
    }

    public function getModel() {
        return $this->_model;
    }
}

$honda_accord = new Car('Honda', 'Accord');
$honda_civic = new Car('Honda', 'Civic');

$cars = Car::getCars();
$cars = array_map(function ($car) {
    return $car->getMake() . ' ' . $car->getModel();
}, $cars);

echo implode("\n", $cars);