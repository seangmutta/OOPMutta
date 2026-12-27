<?php
class Person {
    private $id;
    private $name;
    private $gender;
    private $email;
    private $age;
    private $address;

    public function __construct(string $id, string $name,string $gender,
    string $email,string $age,string $address){
        $this->id = $id;
        $this->name = $name;
        $this->gender = $gender;
        $this->email = $email;
        $this->age = $age;
        $this->address = $address;
    }
    //Genters and Setters
    //Get = return
    //Set =
    public function getId(): string {
        return $this->id;
    }
    public function setId(string $id):void {
        $this->id = $id;
    }


    public function getName(): string {
        return $this->name;
    }
    public function setName(string $name):void {
        $this->name = $name;
    }



    public function getGender(): string {
        return $this->gender;
    }
    public function setGender(string $gender):void {
        $this->gender = $gender;
    }


    public function getEmail(): string {
        return $this->Email;
    }
    public function setEmail(string $email):void {
        $this->email = $email;
    }



    public function getAge(): string {
        return $this->age;
    }
    public function setAge(string $age):void {
        $this->age = $age;
    }



    public function getAddress(): string {
        return $this->address;
    }
    public function setAddress(string $address):void {
        $this->address = $address;
    }
   
}
?>