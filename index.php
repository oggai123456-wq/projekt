<?php

session_start();

$rätt_lösenord = "ABC123"; // Definierar rätt lösenord.

$namn = "";


if(isset($_SESSION["logged_in"])){
    // Om vi är inloggade.
    $namn = $_SESSION["name"];
    echo "Välkommen $namn";
}else{
    // Om vi inte är inloggade
    $namn = $_GET["name"];
    $inmatat_lösenord = $_GET["password"]; // Användarens inmatning.


    if(isset($_GET["password"])){ // Ser om "password" -nyckeln är definierad.
        if($inmatat_lösenord == $rätt_lösenord){ // Jämför variablerna
        //  Loggar in användaren
            $_SESSION["logged_in"] = true;
            $_SESSION["name"] = $namn;
        }else{
            echo "Fel lösenord."; // Berättar att lösenordet är fel.
}
}else{
    echo "Vänligen skriv ditt lösenord.";
}


}





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>



    
</body>
</html>