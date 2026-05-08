<?php

class Person {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }
    
    public function displayInfo() {
        echo "Hello my name is $this->name and I am $this->age years old";
    }
}

class Students extends Person {
    public function study() {
        echo "{$this->name} is studying";
    }
}

$person1 = new Person("Ayoub", 20);
$person1->displayInfo();

echo "<br/>";

$person2 = new Students("Bilal",22);
$person2->study();

?>