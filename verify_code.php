<?php
session_start();

if (!isset($_SESSION["reset_email"])) {
    header("Location: forgot_password.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["code"]);

    if (time() > $_SESSION["reset_expire"]) {
        $message = "⏰ Le code a expiré. Veuillez recommencer.";
        session_destroy();
    } elseif ($code == $_SESSION["reset_code"]) {
        header("Location: reset_password.php");
        exit;
    } else {
        $message = "❌ Code incorrect. Réessayez.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Vérification du code</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow-sm" style="width:380px;">
    <h4 class="text-center text-success mb-3"><i class="fa fa-key"></i> Vérifie ton code</h4>
    <form method="POST">
      <div class="mb-3">
        <label>Code reçu :</label>
        <input type="text" name="code" maxlength="6" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Valider le code</button>
    </form>
    <?php if ($message): ?>
      <p class="text-center text-danger mt-3"><?= $message ?></p>
    <?php endif; ?>
    <p class="text-center mt-3"><a href="forgot_password.php">Renvoyer le code</a></p>
  </div>
</body>
</html>
