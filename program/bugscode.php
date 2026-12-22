<?php

class Car (
	private static $cars[];

	private $_make;
	private $_model;

	/*public function __constructor($make, $model) {
		$this->_make = $make;
		$this->_model = $model;

		self::$cars[] = $this;
	}*/
	public functon __set($make,$model){
		$this->_make=$make;
		$this->_model=$model;
		self::$cars[] = $this;
	}
	//public function getCars() {
	public function __call($fun,$arg){
			return self::$cars=$arg;
		}
	}
)

//$honda_accord = new Car('Honda', 'Accord');
$honda_accord= new car();$honda_accord->set('Honda', 'Accord');
//$honda_civic = new Car('Honda', 'Civic');
$honda_civic =new car(); $honda_accord->set('Honda', 'Civic');

$cars = $honda_accord->getCars();
$cars = array_map($cars, function($car) { echo'{$car->_make} {$car->_model}' });
echo implode('\n', $cars);

// --- Expected Output ---
// Honda Accord
// Honda Civic

// --- Notes ---
// Do not change access modifiers. (public/private)
// Do not remove static modifier from $cars.
// Do not remove/comment lines of code, in most cases there is only a small change needed for any given line.
// array_map must be used.
// implode must be used.

// resoved

class Car {
    private static $cars = []; // Must initialize as an array

    private $_make;
    private $_model;

    // In PHP, the constructor is __construct (one underscore short of yours)
    public function __construct($make, $model) {
        $this->_make = $make;
        $this->_model = $model;

        // Access static properties using self::$variable
        self::$cars[] = $this;
    }

    // Must be static to be called via Car::getCars()
    public static function getCars() {
        return self::$cars;
    }

    // Helper methods to access private properties in the array_map
    public function getLabel() {
        return "{$this->_make} {$this->_model}";
    }
}

$honda_accord = new Car('Honda', 'Accord');
$honda_civic = new Car('Honda', 'Civic');

// Use :: for static method calls
$cars = Car::getCars();

// array_map syntax: callback first, then the array. 
// We use the helper method because $_make is private.
$formattedCars = array_map(function($car) { 
    return $car->getLabel(); 
}, $cars);

echo implode("\n", $formattedCars);