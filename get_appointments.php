<?php
session_start();
require 'config.php'; // contient $pdo

header('Content-Type: application/json');

try {
    // Récupérer tous les rendez-vous
    $stmt = $pdo->prepare("
        SELECT id, start_time, end_time, title
        FROM appointments
    ");
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Transformer les rendez-vous au format FullCalendar
    $events = [];
    foreach ($appointments as $appt) {
        $events[] = [
            'id'    => $appt['id'],
            'title' => $appt['title'],
            'start' => $appt['start_time'],
            'end'   => $appt['end_time'],
            'overlap' => false, // pour bloquer les chevauchements dans FullCalendar
            'display' => 'background', // pour indiquer que c’est bloqué
            'color' => '#ff4d4d'
        ];
    }

    echo json_encode($events);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>