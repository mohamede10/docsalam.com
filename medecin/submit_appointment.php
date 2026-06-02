<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false,'message'=>'Vous devez être connecté']); exit;
}

$patient_id = $_SESSION['user_id'];
$medecin_id = $_POST['medecin_id'] ?? null;
$date_rdv = $_POST['date_rdv'] ?? null;
$heure_rdv = $_POST['heure_rdv'] ?? null;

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
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'Erreur serveur']);
}
