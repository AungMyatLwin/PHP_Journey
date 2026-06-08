<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //getting variables from other places
    $fname ="";
    $lname = "";
    $favPet = "";
    ?>
   <p>This is a<?php echo"Awesome";?> paragraph</p>
   <?php echo"this is a paragraph";?> 

   <p>What is variable?</p>
   <?php 
   $name = "Myat Phoo Ngone";
   //scalar types -> string, number, boolean, float.
   echo $name;
   $int = 0;
   $isLove = true;
   $money = 22.3;
   // array type
   $arr = array("","","","","","");
   $newArr= ["","","","","",""];

   // Object types, with instantiate class
   class Car{}
   $object = new Car();
   ?>

   <p>The name is <?php echo $name;?></p>
   <?php $names; ?>

   <p>Getting variables</p>
   <?php 
   if(isset($_GET["firstname"]) && isset($_GET["firstname"]) && isset($_GET["favouritepet"])){
    $fname = $_GET["firstname"];
    $lname = $_GET["lastname"];
    $favPet = $_GET["favouritepet"];
    echo "".$fname."".$lname."".$favPet;
    var_dump($fname, $lname, $favPet);
   }
    else{
        echo "";
    }
    // isset is good but for better security, we have to utilize better method.
    if($_SERVER["REQUEST_METHOD"]=="GET"){
        $fname = htmlspecialchars($_GET["firstname"]);
        // $fname = FILTER_INPUT(INPUT_GET, "firstname", FILTER_SANITIZE_STRING);
        $fname = $_GET["firstname"];
        $lname = $_GET["lastname"];
        $favPet = $_GET["favouritepet"];
        echo "".$fname."".$lname."".$favPet;
        var_dump($fname, $lname, $favPet);
    }else{
        header("./Forms.php");
    }
?>
</body>
</html>