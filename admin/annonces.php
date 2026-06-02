<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $message = $_POST['message'];

    $stmt = $pdo->prepare("INSERT INTO annonces (title, message, created_at) VALUES (:title, :message, NOW())");
    $stmt->execute(['title' => $title, 'message' => $message]);

    $success = "Annonce publiée avec succès !";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Publier une Annonce</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <h2 class="mb-4">Publier une annonce</h2>
  <?php if(isset($success)): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Titre</label>
      <input type="text" class="form-control" name="title" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Message</label>
      <textarea class="form-control" name="message" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Publier</button>
    <a href="dashboard_admin.php" class="btn btn-secondary">⬅ Retour</a>
  </form>
</body>
</html>
