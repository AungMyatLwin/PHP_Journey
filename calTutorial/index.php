<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <!-- *** ADD THIS LINE TO LINK THE CSS FILE *** -->
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
        <input type="number" name="num1" placeholder="Number 1" required>
        <select name="operator">
            <option value="add">+</option>
            <option value="minus">-</option>
            <option value="divide">/</option>
            <option value="multiply">*</option>
            <option value="modulus">%</option> 
        </select>
        <input type="number" name="num2" placeholder="Number 2" required>
        <input type="submit"/>
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $num1 = filter_input(INPUT_POST, "num1", FILTER_SANITIZE_NUMBER_INT);
        $num2 = filter_input(INPUT_POST, "num2", FILTER_SANITIZE_NUMBER_INT);
        $operator = htmlspecialchars($_POST["operator"]);


        if(!empty($num1) && !empty($num2)){
            switch($operator){
            case "add":
                echo "<p>".$num1 + $num2."</>" ;
                break;
            case "minus":
                echo "<p>".$num1 - $num2."</>" ;
                break;
            case "divide":
                echo "<p>".$num1 / $num2."</>" ;
                break;
            case "multiply":
                echo "<p>".$num1 * $num2."</>" ;
                break;
            case "modulus":
                echo "<p>".$num1 % $num2."</>" ;
                break;
            default: 
                echo "<p>"."Something went horrible wrong"."</>";
                break;
        }
    }
    }
    ?>
</body>
</html>
