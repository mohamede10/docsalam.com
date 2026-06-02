<?php
session_start();
require_once "../config/db.php";

// Inclure Twilio
require_once '../vendor/autoload.php';
use Twilio\Rest\Client;

// Vérifier les paramètres
if(!isset($_GET['id']) || !isset($_GET['action'])){
    die("Paramètres manquants.");
}

$doctor_id = (int)$_GET['id']; // correspond à users.id
$action = $_GET['action'];

try {
    // Récupérer le médecin depuis users + doctors_info
    $stmt = $pdo->prepare("
        SELECT u.id, u.first_name, u.last_name, u.email, u.phone, d.statut
        FROM users u
        INNER JOIN doctors_info d ON u.id = d.user_id
        WHERE u.id = ?
    ");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$doctor){
        die("Médecin introuvable.");
    }

    $email = $doctor['email'];
    $phone = $doctor['phone'];
    $prenom = $doctor['first_name'];
    $nom = $doctor['last_name'];

    if($action === 'valider'){
        // Mettre à jour le statut
        $stmt = $pdo->prepare("UPDATE doctors_info SET statut='valide' WHERE user_id=?");
        $stmt->execute([$doctor_id]);

        $message_mail = "Bonjour $prenom $nom,\n\nVotre inscription sur DocSalam a été validée. Vous pouvez désormais vous connecter.\n\nCordialement,\nL'équipe DocSalam";
        $message_sms = "Votre inscription DocSalam a été validée. Vous pouvez maintenant vous connecter.";

    } elseif($action === 'rejeter'){
        $stmt = $pdo->prepare("UPDATE doctors_info SET statut='rejete' WHERE user_id=?");
        $stmt->execute([$doctor_id]);

        $message_mail = "Bonjour $prenom $nom,\n\nVotre inscription sur DocSalam a été rejetée. Veuillez contacter l'administrateur.\n\nCordialement,\nL'équipe DocSalam";
        $message_sms = "Votre inscription DocSalam a été rejetée. Contactez l'administrateur.";

    } else {
        die("Action invalide.");
    }

    // --- Envoi Email ---
    $subject = "Mise à jour de votre inscription DocSalam";
    $headers = "From: no-reply@docsalem.com\r\nReply-To: no-reply@docsalem.com";
    mail($email, $subject, $message_mail, $headers);

    // --- Envoi SMS via Twilio ---
    $sid    = "TWILIO_SID";
    $token  = "TWILIO_AUTH_TOKEN";
    $twilio = new Client($sid, $token);

    try {
        $twilio->messages->create(
            $phone, // numéro du médecin
            [
                'from' => "TWILIO_PHONE",
                'body' => $message_sms
            ]
        );
    } catch(Exception $e){
        error_log("Erreur SMS Twilio: " . $e->getMessage());
    }

    // Redirection avec message de succès
    header("Location: medecins.php?success=1");
    exit;

} catch(PDOException $e){
    die("Erreur: " . $e->getMessage());
}
?>
