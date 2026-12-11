<?php
require_once 'fonctions.php';
require_once 'db.php';

$pdo = getConnexion();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> INSCRIPTION </h1>

    <?php
    if(isset($_POST["email"], $_POST["password"])){
    $user=$_POST["email"];
    $password=$_POST["password"];

    $sql= "SELECT email,password FROM users WHERE email = '$user' AND '$password' ";
    $result = $pdo->query($sql)->rowCount();
    echo($result);
    }
    ?>

    <form method="post" action="login.php">

        <label for="size_1">Email</label>
        <input type="text" name="email" value="">

        <label for="size_1">Password</label>
        <input type="text" name="password" value="">

        <input type="submit" action="">
    </form>
</body>
</html>