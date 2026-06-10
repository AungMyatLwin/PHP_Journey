<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $fruits = ["apple", "orange", "arrayFruits","Vapor"];
    echo $fruits[0];
    $fruits[] = "ORr" ;
    echo $fruits[count($fruits)-1];
    unset($fruits[count($fruits)-1]);
    array_splice($fruits,0,1);
    echo $fruits[count($fruits)-1];

    $tasks - [
        "Associated"=> "Arrays",
    ]
    ?>
</body>
</html>