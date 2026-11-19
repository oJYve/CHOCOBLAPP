<?php
require_once 'db.php';
require_once 'fonctions.php';

$pdo = getConnexion();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chocoblapp</title>
</head>
<body>
    <h1> Chocoblapp </h1>
    <?php
    $menu = "<ul> <li> 1 - Liste des joueurs </li> <li> 2 - Classement des moins Chocoblastés </li> <li> 3 - Classement des plus Chocoblastés </li> <li> 4 - Classement des Chocoblasteurs</li>  <li>  5 - Déclarer un chocoblast </li> <li> 6 - Dernier Chocoblast</li> </ul>" ; 
    echo "$menu";
    $choix = $_POST['choice'];
    ?>
    <form method="post" action="menu_web.php">
        <input type="text" name="choice" value="">
        <input type="submit" action="">
    </form>

    <?php

        if ($choix == '1'){
            listeJoueurs($pdo);
        }

        if ($choix == '2'){
            classementVictimes($pdo, 'ASC');
        }

        if ($choix == '3'){
            classementVictimes($pdo, 'DESC');
        }

        if ($choix == '4'){
            classementAuteurs($pdo, 'DESC');
        }

        if ($choix == '5'){
            declarerChocoblast($pdo);
        }

        if ($choix == '6'){
            dernierChocoblast($pdo);
        }

    ?>
</body>
</html>

