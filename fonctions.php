<?php
/*function login(string $login, string $motDePasse, PDO $pdo) : int|null
{
    $sql = 'SELECT id FROM joueurs WHERE login=\''.$login.'\' AND password=md5(\''.$motDePasse.'\')';
    $ligne = $pdo->query($sql)->fetch();
    if(isset($ligne['id']))
        {
            return $ligne['id'];
        }
    else {
        return null;
    }
}*/


function dernierChocoblast(PDO $pdo): void
{
    $sql = "SELECT chocoblast.date_chocoblast,
                   auteur.prenom AS auteur,
                   victime.prenom AS victime
            FROM Chocoblast AS chocoblast
            JOIN Joueurs AS auteur ON chocoblast.id_auteur = auteur.id
            JOIN Joueurs AS victime ON chocoblast.id_victime = victime.id
            ORDER BY chocoblast.date_chocoblast DESC,
                     chocoblast.id_chocoblast DESC
            LIMIT 1";

    $ligne = $pdo->query($sql)->fetch();

    if ($ligne === false) {
        echo "Aucun chocoblast enregistré." . PHP_EOL;
        return;
    }

    $date = date('d/m/Y', strtotime($ligne['date_chocoblast']));

    echo $ligne['auteur'] . " a chocoblasté " . $ligne['victime']
       . " le " . $date . PHP_EOL;
}

function classementVictimes(PDO $pdo, string $ordre = 'ASC'): void
{
    $sens = ($ordre === 'DESC') ? 'DESC' : 'ASC';

    $sql = "SELECT joueur.prenom, joueur.nom,
                   COUNT(chocoblast.id_chocoblast) AS nb
            FROM Joueurs AS joueur
            LEFT JOIN Chocoblast AS chocoblast
                   ON chocoblast.id_victime = joueur.id
            GROUP BY joueur.id, joueur.prenom, joueur.nom
            ORDER BY nb $sens";

    $lignes = $pdo->query($sql)->fetchAll();

    foreach ($lignes as $l) {
        echo $l['prenom'] . " " . $l['nom'] . " : " . $l['nb'] . PHP_EOL;
    }
}

function classementAuteurs(PDO $pdo, string $ordre = 'DESC'): void
{
    $sens = ($ordre === 'ASC') ? 'ASC' : 'DESC';

    $sql = "SELECT joueur.prenom, joueur.nom,
                   COUNT(chocoblast.id_chocoblast) AS nb
            FROM Joueurs AS joueur
            LEFT JOIN Chocoblast AS chocoblast
                   ON chocoblast.id_auteur = joueur.id
            GROUP BY joueur.id, joueur.prenom, joueur.nom
            ORDER BY nb $sens";

    $lignes = $pdo->query($sql)->fetchAll();

    foreach ($lignes as $l) {
        echo $l['prenom'] . " " . $l['nom'] . " : " . $l['nb'] . PHP_EOL;
    }
}

function listeJoueurs(PDO $pdo): void
{
    $sql = "SELECT joueur.prenom, joueur.nom,
                   (SELECT COUNT(*) FROM Chocoblast
                    WHERE id_auteur = joueur.id) AS nb_effectues,
                   (SELECT COUNT(*) FROM Chocoblast
                    WHERE id_victime = joueur.id) AS nb_subis
            FROM Joueurs AS joueur
            ORDER BY joueur.nom";

    foreach ($pdo->query($sql)->fetchAll() as $l) {
        echo $l['prenom'] . " " . $l['nom']
           . " — effectués : " . $l['nb_effectues']
           . " | subis : " . $l['nb_subis'] . PHP_EOL;
    }
}

function rechercher(PDO $pdo): void
{
    
}

function declarerChocoblast(PDO $pdo): void
{
    $joueurs = $pdo->query("SELECT id, prenom, nom FROM joueurs ORDER BY nom")
                   ->fetchAll();

    echo PHP_EOL . "Joueurs :" . PHP_EOL;
    foreach ($joueurs as $j) {
        echo "  " . $j['id'] . " - " . $j['prenom'] . " " . $j['nom'] . PHP_EOL;
    }

    $ids = array_column($joueurs, 'id');

    echo "Numéro de l'auteur : ";
    $auteur = (int) trim(fgets(STDIN));

    echo "Numéro de la victime : ";
    $victime = (int) trim(fgets(STDIN));

    if (!in_array($auteur, $ids) || !in_array($victime, $ids)) {
        echo "Numéro invalide." . PHP_EOL;
        return;
    }

    if ($auteur === $victime) {
        echo "On ne peut pas se chocoblaster soi-même." . PHP_EOL;
        return;
    }

    echo "Date (JJ/MM/AAAA) : ";
    $saisie = trim(fgets(STDIN));
    $date = DateTime::createFromFormat('d/m/Y', $saisie);

    if ($date === false) {
        echo "Date invalide." . PHP_EOL;
        return;
    }

    $sql = "INSERT INTO chocoblast (date_chocoblast, id_auteur, id_victime)
            VALUES (?, ?, ?)";

    $pdo->prepare($sql)->execute([
        $date->format('Y-m-d'),
        $auteur,
        $victime,
    ]);

    echo "Chocoblast enregistré." . PHP_EOL;
}
