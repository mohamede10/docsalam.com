<?php
header("Content-Type: application/json");
require_once "../config/db.php"; // adapte le chemin si besoin

// Lire les données JSON envoyées par fetch()
$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    echo json_encode(["success" => false, "message" => "Aucune donnée reçue"]);
    exit;
}

// Récupération et nettoyage
$user_id = intval($input["user_id"] ?? 0);
$montant = floatval($input["montant"] ?? 0);
$devise  = $input["devise"] ?? "GNF";
$methode = $input["methode"] ?? "especes";

if ($user_id <= 0 || $montant <= 0) {
    echo json_encode(["success" => false, "message" => "Paramètres invalides"]);
    exit;
}

// Générer une référence unique
$reference = strtoupper(uniqid("PAY"));

// Simulation paiement (ici tu peux mettre success = true toujours pour test)
$simulate_success = true; // mettre false pour simuler un échec
$statut = $simulate_success ? 'valide' : 'echoue';

try {
    $stmt = $pdo->prepare("
        INSERT INTO paiements (user_id, montant, devise, methode, reference, statut)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $montant, $devise, $methode, $reference, $statut]);

    $paymentId = $pdo->lastInsertId();

    if ($simulate_success) {
        echo json_encode([
            "success"   => true,
            "id"        => $paymentId,
            "reference" => $reference,
            "message"   => "Paiement simulé avec succès",
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Paiement simulé échoué",
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Erreur enregistrement paiement : " . $e->getMessage()
    ]);
}
