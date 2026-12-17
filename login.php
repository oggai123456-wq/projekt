<?php

session_start();

$conn = new mysqli("localhost", "Oskar", "ABC123", "store");

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE name='$username' AND password='$password'";

    $result = $conn->query($sql);
    if($result->num_rows === 1){
        $_SESSION["logged_in"] = true;
        echo "Du har loggat in.";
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
    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="username">
        <input type="password" name="password" placeholder="password">
        <button type="submit">LOGIN</button>
</form>
</body>
</html>