<?php

$conn = new mysqli("localhost", "Oskar", "ABC123", "store");

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "INSERT INTO users (name, password)
    VALUES ('$username', '$password')";

    $conn->query($sql);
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
    <form action="register.php" method="POST">
        <input type="text" name="username" placeholder="username">
        <input type="password" name="password" placeholder="password">
        <button type="submit">REGISTER</button>
</form>
</body>
</html>