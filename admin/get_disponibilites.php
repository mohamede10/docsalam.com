<?php
require_once "../config/db.php";

header('Content-Type: application/json');

$medecin_id = $_GET['medecin_id'] ?? 0;

if (!$medecin_id) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT jour, heure_debut, heure_fin
    FROM disponibilites_medecin
    WHERE medecin_id = ?
");
$stmt->execute([$medecin_id]);
$dispos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$events = [];
$jours_semaine = ['Lundi'=>1,'Mardi'=>2,'Mercredi'=>3,'Jeudi'=>4,'Vendredi'=>5,'Samedi'=>6,'Dimanche'=>0];

foreach ($dispos as $d) {
    $events[] = [
        'title' => 'Disponible',
        'daysOfWeek' => [$jours_semaine[$d['jour']]], // FullCalendar utilise 0=Dimanche, 1=Lundi...
        'startTime' => $d['heure_debut'],
        'endTime' => $d['heure_fin'],
        'display' => 'background', // couleur différente
    ];
}

echo json_encode($events);
