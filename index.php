<?php

$username = $_POST["username"];
$password = $_POST["password"];

$mängd = $_GET["amount"];
$meddelande = $_GET["message"];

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

<?php

echo $mängd;

for($i=0; $i<$mängd; $i++;) {
    if($mängd>100;){
        $mängd = 50;
    }
    echo $meddelande;
}
?>


</body>
</html>