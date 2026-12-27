
<?php

// Parent Class
class Student {

    public $name;
    public $age;

    // Constructor
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    // Method
    public function introduce() {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
    }
}

// Child Class (Inheritance)
class ITStudent extends Student {

    public function study() {
        echo $this->name . " is studying PHP programming.";
    }
}

// Create Object
$student1 = new ITStudent("Mutta", 20);

// Call Methods
$student1->introduce();
$student1->study();

?>
