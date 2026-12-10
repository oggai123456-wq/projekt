<?php

session_start();

$_SESSION[""];

$inmatat_lösenord = $_GET["password"]; // Användarens inmatning.
$rätt_lösenord = "ABC123"; // Definierar rätt lösenord.

if(isset($_SESSION["logged_in"])){
    echo "Du är inloggad.";
}else{
    if(isset($_GET["password"])){ // Ser om "password" -nyckeln är definierad.
    if($inmatat_lösenord == $rätt_lösenord){ // Jämför variablerna
    //  Loggar in användaren
    echo "Du har loggat in."; // Berättar att användaren har loggat in.
    $_SESSION["logged_in"] = true;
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