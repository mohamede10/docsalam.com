<?php
$host = "localhost";
$dbname = "u571860992_docsalam";
$username = "u571860992_docsalam"; // XAMPP par défaut
$password = "12345.MKc";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>