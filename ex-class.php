
<?php
class Student {

    // Properties
    public $name;
    public $age;
    public $major;

    // Method
    public function introduce() {
        echo "My name is " . $this->name . "<br>";
        echo "I am " . $this->age . " years old.<br>";
        echo "My major is " . $this->major;
    }
}

// Create an object
$student1 = new Student();

// Assign values
$student1->name = "Mutta";
$student1->age = 20;
$student1->major = "Information Technology";

// Call method
$student1->introduce();
?>
