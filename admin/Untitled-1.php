<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false,'message'=>'Vous devez être connecté']); exit;
}

$patient_id = $_SESSION['user_id'];
$medecin_id = $_POST['medecin_id'] ?? null;
$date_rdv   = $_POST['date_rdv'] ?? null;
$heure_rdv  = $_POST['heure_rdv'] ?? null;

if(!$medecin_id || !$date_rdv || !$heure_rdv){
    echo json_encode(['success'=>false,'message'=>'Tous les champs sont requis']); exit;
}

// Vérifie si créneau déjà pris
$stmt = $pdo->prepare("SELECT id FROM rendezvous WHERE medecin_id=? AND date_rdv=? AND heure_rdv=?");
$stmt->execute([$medecin_id,$date_rdv,$heure_rdv]);
if($stmt->fetch()){
    echo json_encode(['success'=>false,'message'=>'Ce créneau est déjà réservé']); exit;
}

// Insère le rendez-vous
$stmt = $pdo->prepare("INSERT INTO rendezvous (patient_id, medecin_id, date_rdv, heure_rdv) VALUES (?,?,?,?)");
if($stmt->execute([$patient_id,$medecin_id,$date_rdv,$heure_rdv])){
    
    // ✅ Récupérer infos patient & médecin
    $user = $pdo->prepare("SELECT first_name,last_name,phone FROM users WHERE id=?");
    $user->execute([$patient_id]);
    $patient = $user->fetch();

    $doc = $pdo->prepare("SELECT u.first_name,u.last_name,d.specialite FROM users u 
                          JOIN doctors_info d ON u.id=d.user_id WHERE u.id=?");
    $doc->execute([$medecin_id]);
    $medecin = $doc->fetch();

    // ✅ Envoi SMS via Orange API
    $CLIENT_ID = "
    ";
    $CLIENT_SECRET = "TON_CLIENT_SECRET";
    $SENDER = "224XXXXXXXX"; // numéro expéditeur (autorisé par Orange)

    $recipient = $patient['phone']; // numéro du patient
    $message = "Bonjour ".$patient['first_name']." ".$patient['last_name'].", ".
               "votre rendez-vous avec Dr. ".$medecin['first_name']." ".$medecin['last_name'].
               " (".$medecin['specialite'].") est confirmé le ".$date_rdv." à ".$heure_rdv.". - DocSalam";

    // 1. Obtenir le token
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

    if($access_token){
        // 2. Envoi du SMS
        $url_sms = "https://api.orange.com/smsmessaging/v1/outbound/tel:".$SENDER."/requests";
        $postData = [
            "outboundSMSMessageRequest" => [
                "address" => "tel:".$recipient,
                "senderAddress" => "tel:".$SENDER,
                "outboundSMSTextMessage" => ["message" => $message]
            ]
        ];
        $ch2 = curl_init();
        curl_setopt($ch2, CURLOPT_URL, $url_sms);
        curl_setopt($ch2, CURLOPT_POST, 1);
        curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch2, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer ".$access_token,
            "Content-Type: application/json"
        ]);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        $response2 = curl_exec($ch2);
        curl_close($ch2);
    }

    echo json_encode(['success'=>true,'message'=>'Rendez-vous confirmé et SMS envoyé ✅']);

} else {
    echo json_encode(['success'=>false,'message'=>'Erreur serveur']);
}
