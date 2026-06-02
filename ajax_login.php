<?php
session_start();
require_once "config/db.php";

$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email']);
$password = trim($data['password']);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password, $user['password'])){
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    echo json_encode(['success'=>true, 'user'=>['id'=>$user['id'], 'first_name'=>$user['first_name'], 'last_name'=>$user['last_name']]]);
} else {
    echo json_encode(['success'=>false, 'message'=>'Email ou mot de passe incorrect']);
}
?>
