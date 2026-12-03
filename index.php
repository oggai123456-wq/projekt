<?php

$name = "Bob";

echo $name;

$index = $_GET["index"];

Values[0] = 5;
Values[1] = 10;

Values["Hej"] = 5;
Values["Hejdå"] = 10;


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
        <?php
        echo "Du har valt index nr $index";

        ?>
    </p>
    
</body>
</html>