<?php
session_start();
require_once "../config/db.php";

// Vérifie que le médecin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'medecin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID du rendez-vous manquant.");
}

$rdvId = (int)$_GET['id'];

// Récupérer infos patient et médecin
$stmt = $pdo->prepare("
    SELECT r.id, u.first_name, u.last_name, u.email, u.phone, d.phone AS medecin_phone
    FROM rendezvous r
    JOIN users u ON r.patient_id = u.id
    JOIN users d ON r.medecin_id = d.id
    WHERE r.id = ?
");
$stmt->execute([$rdvId]);
$info = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$info) {
    die("Rendez-vous non trouvé.");
}

$patientEmail = $info['email'];
$patientPhone = $info['phone'];
$medecinPhone = $info['medecin_phone'];

// Message à envoyer
$message = "Bonjour {$info['first_name']},\n\nLe médecin ({$medecinPhone}) ne peut pas continuer le rendez-vous avec vous, mais vous serez assisté par un autre médecin compétent.";

// ---------------- Email ----------------
$subject = "Changement de médecin pour votre rendez-vous";
$headers = "From: no-reply@docsalam.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$emailStatus = mail($patientEmail, $subject, $message, $headers)
    ? "Email envoyé avec succès à {$patientEmail}."
    : "Échec de l'envoi de l'email.";

// ---------------- SMS (Twilio) ----------------
require_once __DIR__ . '/../vendor/autoload.php';
use Twilio\Rest\Client;

$twilioSid   = "ACa75f466a1e4e62f6bb837c0560b49af9";
$twilioToken = "baeaa12189a8c55908839f8c53e031d0";  // Remplace par ton vrai Auth Token Twilio
$twilioPhone = "+19784403906";      // Ton numéro Twilio vérifié

$smsStatus = "";
try {
    $client = new Client($twilioSid, $twilioToken);

    // Assure que le numéro patient commence par le code pays (ex: +224 pour Guinée)
    $to = $patientPhone;
    if(substr($to, 0, 1) != '+') {
        $to = '+224'.$to; // adapte selon le pays
    }

    $client->messages->create(
        $to,
        [
            'from' => $twilioPhone,
            'body' => $message
        ]
    );

    $smsStatus = "SMS envoyé avec succès à {$to}.";
} catch (Exception $e) {
    $smsStatus = "Échec de l'envoi du SMS: " . $e->getMessage();
}

// Redirection vers la page des patients avec messages
header("Location: patients_attente.php?notif=1&email=" . urlencode($emailStatus) . "&sms=" . urlencode($smsStatus));
exit;
?>
