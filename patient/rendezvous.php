<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit;
}

$id_patient = $_SESSION['id'];

// Liste des médecins
$medecins = $pdo->query("SELECT id, name, specialty FROM doctors WHERE statut='valide'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medecin = $_POST['medecin'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];

    $stmt = $pdo->prepare("INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv, heure, statut) VALUES (:p,:m,:d,:h,'en attente')");
    $stmt->execute(['p'=>$id_patient,'m'=>$medecin,'d'=>$date,'h'=>$heure]);

    $msg = "✅ Rendez-vous demandé avec succès !";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Prendre Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
  <h2 class="mb-4">📅 Prendre un Rendez-vous</h2>
  <?php if(isset($msg)): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>
  <form method="POST" class="card p-4">
    <div class="mb-3">
      <label>Médecin</label>
      <select name="medecin" class="form-select" required>
        <option value="">-- Choisir --</option>
        <?php foreach($medecins as $m): ?>
          <option value="<?= $m['id'] ?>"><?= $m['name']." (".$m['specialty'].")" ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Date</label>
      <input type="date" name="date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Heure</label>
      <input type="time" name="heure" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Demander</button>
    <a href="dashboard_patient.php" class="btn btn-secondary">⬅ Retour</a>
  </form>
</body>
</html>
