<?php
require 'config/db.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: doctors_list.php");
    exit;
}

$id = intval($_GET['id']);

// Récupérer les informations du médecin
$stmt = $pdo->prepare("SELECT * FROM medecins WHERE id = ?");
$stmt->execute([$id]);
$doctor = $stmt->fetch();

if(!$doctor){
    echo "Médecin introuvable.";
    exit;
}

// Traitement du formulaire
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $specialite = $_POST['specialite'];
    $statut = $_POST['statut'];

    $update = $pdo->prepare("UPDATE medecins SET nom=?, email=?, telephone=?, specialite=?, statut=? WHERE id=?");
    $update->execute([$nom, $email, $telephone, $specialite, $statut, $id]);

    header("Location: view_doctor.php?id=$id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Médecin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<div class="card p-4">
  <h3 class="mb-4">Modifier Médecin <strong><?= htmlspecialchars($doctor['nom']) ?></strong></h3>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nom complet</label>
      <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($doctor['nom']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($doctor['email']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Téléphone</label>
      <input type="text" class="form-control" name="telephone" value="<?= htmlspecialchars($doctor['telephone']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Spécialité</label>
      <input type="text" class="form-control" name="specialite" value="<?= htmlspecialchars($doctor['specialite']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Statut</label>
      <select class="form-control" name="statut">
        <option value="Validé" <?= $doctor['statut'] == 'Validé' ? 'selected' : '' ?>>Validé</option>
        <option value="En attente" <?= $doctor['statut'] == 'En attente' ? 'selected' : '' ?>>En attente</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">✅ Enregistrer</button>
    <a href="view_doctor.php?id=<?= $doctor['id'] ?>" class="btn btn-secondary">Annuler</a>
  </form>
</div>

</body>
</html>
