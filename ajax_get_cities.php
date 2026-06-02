<?php
require_once "config/db.php";

$country = $_GET['country'] ?? '';
if(!$country) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT ville FROM villes WHERE pays = ? ORDER BY ville ASC");
$stmt->execute([$country]);
$cities = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($cities);
