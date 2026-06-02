<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["reset_email"])) {
    header("Location: forgot_password.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pass1 = $_POST["password"];
    $pass2 = $_POST["confirm_password"];

    if ($pass1 !== $pass2) {
        $message = "❌ Les mots de passe ne correspondent pas.";
    } elseif (strlen($pass1) < 6) {
        $message = "⚠️ Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $hash = password_hash($pass1, PASSWORD_BCRYPT);
        $email = $_SESSION["reset_email"];

        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hash, $email]);

        session_destroy();
        header("Location: login.php?reset=success");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Nouveau mot de passe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow-sm" style="width:380px;">
    <h4 class="text-center text-success mb-3"><i class="fa fa-lock"></i> Nouveau mot de passe</h4>
    <form method="POST">
      <div class="mb-3">
        <label>Nouveau mot de passe :</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Confirmez le mot de passe :</label>
        <input type="password" name="confirm_password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Mettre à jour</button>
    </form>
    <?php if ($message): ?>
      <p class="text-center text-danger mt-3"><?= $message ?></p>
    <?php endif; ?>
  </div>
</body>
</html>
