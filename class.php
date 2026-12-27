<!--Create class of person-->
<?php
class Person {
    private $name;
    private $age;

    public function __construct($name,$age){
        $this->name = $name;
        $this->age = $age;
    } 
    public function getName(){
        return $this->name;
    }
    public function setName($name){
        $this->name = $name;
    }
    public function getAge(){
        return $this->age;    
    }
    public function setAge($age){
        $this->age = $age;
    }
    // Method to display person's information
    public function displayInfo(){
        return $this-> name . "is".$this-> age."years old.";
    }
}
?>