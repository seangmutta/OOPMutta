<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
<<<<<<< HEAD
        require_once 'class.php';  //include = require_once បញ្ជូល

        /*$person = new Person ("Alice",30);
        echo "<h1>" .$person->getName()
        . "is" .$person->getAge()."years old</h1>";

        $person2 = new Person("Bob",25);
         echo "<h1>" .$person->getName()
        . "is" .$person->getAge()."years old</h1>";*/

        $person = new Person("Alice",30);
        echo "<h1>".$person->displayInfo()."</h1>";

        $person->setName("Alice Smith");
        $person->setAge(31);
        echo"<h1>".$person->displayInfo()."</h1>";

        $person = new Person("Bob",25);
        echo "<h1>".$person->displayInfo()."</h1>";

=======
    echo "Hello World";
>>>>>>> d64c1cf0c16d5c7f5ea4b2f3f9b3efe881fdbe17
    ?>
</body>
</html>