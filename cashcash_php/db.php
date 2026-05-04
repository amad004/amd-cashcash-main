<?php
/**
 * Fichier db.php
 * Gère la connexion à la base de données MySQL 'db_cashcash' en utilisant PDO.
 */

$host = '127.0.0.1';
$db   = 'db_cashcash';
$user = 'root'; // Modifiez si nécessaire
$pass = '';     // Modifiez si nécessaire
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
