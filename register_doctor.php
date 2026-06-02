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
    $specialty = trim($_POST['specialty']);
    $hospital = trim($_POST['hospital']);
    $license = trim($_POST['medical_license']);

    // Séparer prénom et nom
    $nameParts = explode(" ", $fullName, 2);
    $first_name = $nameParts[0];
    $last_name  = isset($nameParts[1]) ? $nameParts[1] : '';

    try {
        // 1️⃣ Insérer dans users
        $stmt = $pdo->prepare("
            INSERT INTO users (first_name, last_name, email, password, phone, gender, country, city, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'medecin')
        ");
        $stmt->execute([$first_name, $last_name, $email, $password, $phone, $gender, $country, $city]);

        // Récupérer l'id généré
        $user_id = $pdo->lastInsertId();

        // 2️⃣ Insérer dans doctors_info
        $stmt2 = $pdo->prepare("
            INSERT INTO doctors_info (user_id, specialite, hopital, licence_medicale, statut)
            VALUES (?, ?, ?, ?, 'en_attente')
        ");
        $stmt2->execute([$user_id, $specialty, $hospital, $license]);

        // Rediriger vers login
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
