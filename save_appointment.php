<?php
header("Content-Type: application/json");
require_once "../config/db.php"; // adapte ton chemin si besoin

// Lire données JSON envoyées par fetch()
$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    echo json_encode(["success" => false, "message" => "Aucune donnée reçue"]);
    exit;
}

// Récupération et nettoyage
$medecin_id  = intval($input["medecin_id"] ?? 0);
$patient_id  = intval($input["patient_id"] ?? 0);
$date_rdv    = trim($input["date_rdv"] ?? "");
$heure_rdv   = trim($input["heure_rdv"] ?? "");
$notes       = trim($input["notes"] ?? "");
$payment_id  = intval($input["payment_id"] ?? 0);

if ($medecin_id <= 0 || $patient_id <= 0 || !$date_rdv || !$heure_rdv || $payment_id <= 0) {
    echo json_encode(["success" => false, "message" => "Paramètres invalides"]);
    exit;
}

try {
    // Vérifier que le paiement existe et est "en_attente" ou "valide"
    $stmt = $pdo->prepare("SELECT id, statut FROM paiements WHERE id = ? AND user_id = ?");
    $stmt->execute([$payment_id, $patient_id]);
    $paiement = $stmt->fetch();

    if (!$paiement) {
        echo json_encode(["success" => false, "message" => "Paiement introuvable"]);
        exit;
    }

    if ($paiement["statut"] === "echoue") {
        echo json_encode(["success" => false, "message" => "Paiement échoué"]);
        exit;
    }

    // Insérer le rendez-vous
    $stmt = $pdo->prepare("
        INSERT INTO rendezvous (medecin_id, patient_id, date_rdv, heure_rdv, statut, notes)
        VALUES (?, ?, ?, ?, 'en_attente', ?)
    ");
    $stmt->execute([$medecin_id, $patient_id, $date_rdv, $heure_rdv, $notes]);

    $rdvId = $pdo->lastInsertId();

    // Mettre à jour le paiement comme "valide"
    $stmt = $pdo->prepare("UPDATE paiements SET statut = 'valide' WHERE id = ?");
    $stmt->execute([$payment_id]);

    echo json_encode([
        "success" => true,
        "rdv_id" => $rdvId,
        "message" => "Rendez-vous enregistré avec succès"
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Erreur enregistrement RDV : " . $e->getMessage()
    ]);
}

