<?php
session_start();
require '../config/db.php';

// Vérification que l'utilisateur est bien médecin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'medecin') {
    header("Location: ../login.php");
    exit;
}

$id_medecin = $_SESSION['id'];
$stmt = $pdo->prepare("SELECT * FROM rendez_vous WHERE medecin_id = :id ORDER BY date_rdv ASC");
$stmt->execute(['id' => $id_medecin]);
$rendezvous = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
  <h2 class="mb-4">📅 Mes Rendez-vous</h2>
  <table class="table table-striped">
    <thead class="table-dark">
      <tr>
        <th>Patient</th>
        <th>Date</th>
        <th>Heure</th>
        <th>Statut</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($rendezvous as $rdv): ?>
      <tr>
        <td><?= $rdv['patient_id'] ?></td>
        <td><?= $rdv['date_rdv'] ?></td>
        <td><?= $rdv['heure'] ?></td>
        <td><?= $rdv['statut'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="dashboard_medecin.php" class="btn btn-secondary">⬅ Retour</a>
</body>
</html>
