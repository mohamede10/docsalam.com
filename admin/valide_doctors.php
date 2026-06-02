<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$stmt = $pdo->query("SELECT id, name, email, specialty, hospital, status FROM doctors");
$doctors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Valider Médecins</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <h2 class="mb-4">Médecins en attente de validation</h2>
  <table class="table table-hover">
    <thead class="table-dark">
      <tr>
        <th>Nom</th>
        <th>Email</th>
        <th>Spécialité</th>
        <th>Hôpital</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($doctors as $doc): ?>
      <tr>
        <td><?= htmlspecialchars($doc['name']) ?></td>
        <td><?= htmlspecialchars($doc['email']) ?></td>
        <td><?= htmlspecialchars($doc['specialty']) ?></td>
        <td><?= htmlspecialchars($doc['hospital']) ?></td>
        <td><?= $doc['status'] ?></td>
        <td>
          <a href="approve_doctor.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-success">Valider</a>
          <a href="reject_doctor.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-danger">Refuser</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="dashboard_admin.php" class="btn btn-secondary">⬅ Retour</a>
</body>
</html>
