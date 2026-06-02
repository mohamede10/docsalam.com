<?php
require_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone    = trim($_POST['phone']);
    $gender   = $_POST['gender'];
    $country  = $_POST['country'];
    $city     = $_POST['city'];

    // Séparer le prénom et nom
    $nameParts = explode(" ", $fullName, 2);
    $first_name = $nameParts[0];
    $last_name  = isset($nameParts[1]) ? $nameParts[1] : '';

    try {
        $stmt = $pdo->prepare("INSERT INTO users 
            (first_name, last_name, email, password, role, phone, gender, country, city) 
            VALUES (?, ?, ?, ?, 'patient', ?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $email, $password, $phone, $gender, $country, $city]);

        header("Location: login.php?success=1");
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "❌ Cet email est déjà utilisé.";
        } else {
            echo "Erreur : " . $e->getMessage();
        }
    }
}
?>
