<?php
session_start();
require_once "config/db.php";

// 🔒 Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success'  => false,
        'redirect' => 'login.php',
        'message'  => 'Veuillez vous connecter avant de confirmer votre rendez-vous.'
    ]);
    exit;
}

$patient_id = $_SESSION['user_id'];
$medecin_id = $_POST['medecin_id'] ?? null;
$date_rdv   = $_POST['date_rdv'] ?? null;
$heure_rdv  = $_POST['heure_rdv'] ?? null;

if (!$medecin_id || !$date_rdv || !$heure_rdv) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
    exit;
}

// 🕐 Vérifie si le créneau est déjà réservé
$stmt = $pdo->prepare("SELECT id FROM rendezvous WHERE medecin_id=? AND date_rdv=? AND heure_rdv=?");
$stmt->execute([$medecin_id, $date_rdv, $heure_rdv]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Ce créneau est déjà réservé']);
    exit;
}

// ----------------------
// ✅ Génération du lien Jitsi Meet
// ----------------------
$roomCode = md5($patient_id . $medecin_id . $date_rdv . $heure_rdv . time());
$jitsiLink = "https://meet.jit.si/DocSalam_" . substr($roomCode, 0, 12);

// ----------------------
// ✅ Insertion du rendez-vous avec le lien Jitsi
// ----------------------
$stmt = $pdo->prepare("INSERT INTO rendezvous (patient_id, medecin_id, date_rdv, heure_rdv, meet_link) VALUES (?,?,?,?,?)");

if ($stmt->execute([$patient_id, $medecin_id, $date_rdv, $heure_rdv, $jitsiLink])) {

    // 🔹 Récupération des infos du patient et du médecin
    $user = $pdo->prepare("SELECT first_name,last_name,phone FROM users WHERE id=?");
    $user->execute([$patient_id]);
    $patient = $user->fetch();

    $doc = $pdo->prepare("SELECT u.first_name,u.last_name,d.specialite 
                          FROM users u 
                          JOIN doctors_info d ON u.id=d.user_id 
                          WHERE u.id=?");
    $doc->execute([$medecin_id]);
    $medecin = $doc->fetch();

    // ----------------------
    // 🔹 Envoi du SMS via API Orange (optionnel)
    // ----------------------
    $CLIENT_ID     = "syYvwFj09MZfHVmEakd5YdjpFdkq6pJP";
    $CLIENT_SECRET = "lrozxEdArk6dDaUa9S8iIEMOnDXk5fCeB97osAsYauA8";
    $SENDER        = "224628811827";
    $recipient     = $patient['phone'];

    $message = "Bonjour {$patient['first_name']} {$patient['last_name']}, " .
               "votre rendez-vous avec Dr. {$medecin['first_name']} {$medecin['last_name']} " .
               "({$medecin['specialite']}) est confirmé le {$date_rdv} à {$heure_rdv}. " .
               "Lien de téléconsultation : {$jitsiLink} - DocSalam";

    // Obtenir access token Orange
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.orange.com/oauth/v3/token");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
    curl_setopt($ch, CURLOPT_USERPWD, $CLIENT_ID . ":" . $CLIENT_SECRET);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    $access_token = $data['access_token'] ?? null;

    // Envoi SMS si token valide
    if ($access_token && !empty($recipient)) {
        $url_sms = "https://api.orange.com/smsmessaging/v1/outbound/tel:" . $SENDER . "/requests";
        $postData = [
            "outboundSMSMessageRequest" => [
                "address" => "tel:" . $recipient,
                "senderAddress" => "tel:" . $SENDER,
                "outboundSMSTextMessage" => ["message" => $message]
            ]
        ];

        $ch2 = curl_init();
        curl_setopt($ch2, CURLOPT_URL, $url_sms);
        curl_setopt($ch2, CURLOPT_POST, 1);
        curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch2, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . $access_token,
            "Content-Type: application/json"
        ]);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        $response2 = curl_exec($ch2);
        curl_close($ch2);

        // Journalisation optionnelle
        file_put_contents("sms_log.txt", date("Y-m-d H:i:s") . " " . $response2 . PHP_EOL, FILE_APPEND);
    }

    // ✅ Succès → redirection
    echo json_encode([
        'success'  => true,
        'redirect' => 'patient/dashboard_patient.php', 
        'message'  => 'Rendez-vous confirmé, lien Jitsi créé et SMS envoyé ✅'
    ]);
    exit;

} else {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur lors de la création du rendez-vous']);
}
?>
