<?php
session_start();
require_once "../config/db.php";
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Twilio\Rest\Client;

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
    SELECT r.id,
           u.first_name, u.last_name, u.email, u.phone,
           d.first_name AS medecin_first, d.last_name AS medecin_last,
           d.phone AS medecin_phone, d.country, d.city,
           di.specialite
    FROM rendezvous r
    JOIN users u ON r.patient_id = u.id
    JOIN users d ON r.medecin_id = d.id
    JOIN doctors_info di ON di.user_id = d.id
    WHERE r.id = ?
");
$stmt->execute([$rdvId]);
$info = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$info) {
    die("Rendez-vous non trouvé.");
}

$patientEmail = $info['email'];
$patientPhone = $info['phone'];

// Masquer numéro du médecin (ex: 62****22)
//$maskedPhone = substr($info['medecin_phone'], 0, 2) . "****" . substr($info['medecin_phone'], -2);

// Construire le message
$messageText = "Bonjour {$info['first_name']},\n\n"
             . "Le médecin Dr {$info['medecin_first']} {$info['medecin_last']} "
             . "(spécialité : {$info['specialite']}), basé à {$info['city']} ({$info['country']}), "
             . "ne peut pas continuer le rendez-vous avec vous.\n"
             . "Mais vous serez assisté par un autre médecin compétent.\n\n";
             //. "(Numéro du médecin : {$maskedPhone})";

// ---------------- EMAIL avec PHPMailer ----------------
$emailStatus = "";
try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'mohamedkc237@gmail.com';
    $mail->Password   = 'izzr ekcm zuze uhmz';  // mot de passe application Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('4628.mkc@gmail.com', 'DocSalam');
    $mail->addAddress($patientEmail);

    $mail->Subject = "Changement de médecin pour votre rendez-vous";
    $mail->Body    = $messageText;
    $mail->AltBody = $messageText;

    $mail->send();
    $emailStatus = "Email envoyé avec succès à {$patientEmail}.";
} catch (Exception $e) {
    $emailStatus = "Échec de l'envoi de l'email: " . $mail->ErrorInfo;
}

// ---------------- SMS avec Twilio ----------------
$twilioSid   = "ACa75f466a1e4e62f6bb837c0560b49af9";
$twilioToken = "baeaa12189a8c55908839f8c53e031d0";
$twilioPhone = "+19784403906";

$smsStatus = "";
try {
    $client = new Client($twilioSid, $twilioToken);

    $to = $patientPhone;
    if(substr($to, 0, 1) != '+') {
        $to = '+224'.$to;
    }

    $client->messages->create(
        $to,
        [
            'from' => $twilioPhone,
            'body' => $messageText
        ]
    );
    $smsStatus = "SMS envoyé avec succès à {$to}.";
} catch (Exception $e) {
    $smsStatus = "Échec de l'envoi du SMS: " . $e->getMessage();
}

// Redirection
header("Location: patients_attente.php?notif=1&email=" . urlencode($emailStatus) . "&sms=" . urlencode($smsStatus));
exit;
?>
