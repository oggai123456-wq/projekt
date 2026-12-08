<?php

$username = $_POST["username"];
$password = $_POST["password"];

$rättUsername = "Bob"
$rättPassword = "hemligtLösenord123"

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Logga in</button>
</form>
    
    <?php if($username == $rättUsername && $password == $rättPassword): ?>
        <h1>Välkommen $rättUsername</h1>

        <?php endif; ?>

</body>
</html>