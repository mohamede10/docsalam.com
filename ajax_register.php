<?php
session_start();
require_once "config/db.php";

$data = json_decode(file_get_contents('php://input'), true);
$name = trim($data['name']);
$email = trim($data['email']);
$password = password_hash($data['password'], PASSWORD_DEFAULT);
$phone = $data['phone'];
$country = $data['country'];
$city = $data['city'];
$gender = $data['gender'];

// Vérifier si email existe
$stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);
if($stmt->fetch()){
    echo json_encode(['success'=>false,'message'=>'Email déjà utilisé']);
    exit;
}

// Insérer user
$stmt = $pdo->prepare("INSERT INTO users (first_name,last_name,email,password,phone,country,city,gender) VALUES (?,?,?,?,?,?,?,?)");
$nameParts = explode(' ',$name);
$first_name = $nameParts[0];
$last_name = $nameParts[1] ?? '-';
$stmt->execute([$first_name,$last_name,$email,$password,$phone,$country,$city,$gender]);

$user_id = $pdo->lastInsertId();
$_SESSION['user_id'] = $user_id;
$_SESSION['first_name'] = $first_name;
$_SESSION['last_name'] = $last_name;

echo json_encode(['success'=>true,'user_id'=>$user_id]);
?>
