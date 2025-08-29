<?php
session_start();

$host = 'localhost';
$dbname = 'gestion_recrutements';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $th) {
    // Gestion des erreurs de connexion
    $_SESSION['message_erreur'] = "Une erreur est survenue lors de la connexion à la base de données.";
    header('Location: login.php');
    exit();
}
