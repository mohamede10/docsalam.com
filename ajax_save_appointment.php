<?php
session_start();
require_once "config/db.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$patient_id = $data['patient_id'] ?? null;
$medecin_id = $data['medecin_id'] ?? null;
$date_rdv   = $data['date_rdv'] ?? null;
$heure_rdv  = $data['heure_rdv'] ?? null;
$payment_id = $data['payment_id'] ?? null;

if (!$patient_id || !$medecin_id || !$date_rdv || !$heure_rdv || !$payment_id) {
    echo json_encode(['success' => false, 'message' => 'Paramètres manquants.']);
    exit;
}

try {
    // Vérifier si le paiement est valide
    $stmt = $pdo->prepare("SELECT * FROM paiements WHERE id=? AND user_id=? AND statut='valide'");
    $stmt->execute([$payment_id, $patient_id]);
    $paiement = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$paiement) {
        echo json_encode(['success' => false, 'message' => 'Paiement non trouvé ou non validé.']);
        exit;
    }

    // Vérifier si le créneau est déjà pris
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM rendezvous WHERE medecin_id=? AND date_rdv=? AND heure_rdv=?");
    $stmt->execute([$medecin_id, $date_rdv, $heure_rdv]);
    if ($stmt->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'Ce créneau est déjà réservé.']);
        exit;
    }

    // Insérer le rendez-vous
    $stmt = $pdo->prepare("
        INSERT INTO rendezvous (patient_id, medecin_id, date_rdv, heure_rdv, paiement_id, statut, created_at)
        VALUES (?, ?, ?, ?, ?, 'confirme', NOW())
    ");
    $stmt->execute([$patient_id, $medecin_id, $date_rdv, $heure_rdv, $payment_id]);

    echo json_encode(['success' => true, 'message' => 'Rendez-vous confirmé.']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
