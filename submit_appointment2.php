<?php
session_start();
require 'config/db.php';

header('Content-Type: application/json');

// Vérification connexion utilisateur
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté.']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Mode récupération des rendez-vous
if (isset($_GET['action']) && $_GET['action'] === 'get') {
    $stmt = $pdo->query("SELECT date, time FROM appointments");
    $events = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $events[] = [
            'title' => 'Réservé',
            'start' => $row['date'] . 'T' . $row['time'],
            'allDay' => false,
            'backgroundColor' => '#ff4d4d',
            'borderColor' => '#ff0000'
        ];
    }
    echo json_encode($events);
    exit;
}

// Enregistrement d’un rendez-vous
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    if (!$date || !$time) {
        echo json_encode(['success' => false, 'message' => 'Champs manquants.']);
        exit;
    }

    // Vérifier si déjà réservé
    $stmt = $pdo->prepare("SELECT id FROM appointments WHERE date = ? AND time = ?");
    $stmt->execute([$date, $time]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Ce créneau est déjà pris.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, date, time) VALUES (?, ?, ?)");
    if ($stmt->execute([$user_id, $date, $time])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur enregistrement.']);
    }
}
