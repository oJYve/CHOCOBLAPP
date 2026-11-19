<?php

function getConnexion(): PDO
{
    $hote = 'localhost';
    $base = 'Chocoblapp';
    $utilisateur = 'root';
    $motDePasse = 'rootroot';

    $dsn = "mysql:host=$hote;dbname=$base;charset=utf8mb4";

    return new PDO($dsn, $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}