<?php
// forgot_password.php
session_start();
require_once "config/db.php";
require_once "vendor/autoload.php"; // chemin selon ton projet

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    // Vérifie l’existant
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $code = rand(100000, 999999);
        $_SESSION["reset_email"] = $email;
        $_SESSION["reset_code"] = $code;
        $_SESSION["reset_expire"] = time() + 900;

        // Envoi via PHPMailer
        try {
            $mail = new PHPMailer(true);
            // Paramètres SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';              // changer selon fournisseur
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mohamedkc237@gmail.com';         // ton email SMTP
            $mail->Password   = 'mkbh ywvn fmuu iysl';            // ton mot de passe / app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;// ou PHPMailer::ENCRYPTION_SMTPS
            $mail->Port       = 587;

            // Destinataire
            $mail->setFrom('no-reply@docsalam.com', 'DocSalam');
            $mail->addAddress($email, $user['first_name'].' '.$user['last_name']);

            // Contenu
            $mail->isHTML(true);
            $mail->Subject = 'Code de reinitialisation du mot de passe';
            $mail->Body    = "<p>Bonjour,<br>Votre code de vérification est <strong>$code</strong>.</p><p>Il expirera dans 15 minutes.</p>";
            $mail->AltBody = "Bonjour,\nVotre code de vérification est $code.\nIl expirera dans 15 minutes.";

            $mail->send();

            header("Location: verify_code.php");
            exit;
        } catch (Exception $e) {
            $message = "❌ Échec de l’envoi du mail. Erreur : " . $mail->ErrorInfo;
        }
    } else {
        $message = "Si vous avez un compte chez DocSalam, vous allez recevoir un email.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mot de passe oublié</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow-sm" style="width:380px;">
    <h4 class="text-center text-success mb-3"><i class="fa fa-envelope"></i> Mot de passe oublié</h4>
    <form method="POST">
      <div class="mb-3">
        <label>Email :</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Envoyer le code</button>
    </form>
    <?php if ($message): ?>
      <p class="text-center text-danger mt-3"><?= $message ?></p>
    <?php endif; ?>
    <p class="text-center mt-3"><a href="login.php">Retour à la connexion</a></p>
  </div>
</body>
</html>
