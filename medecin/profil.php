<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'medecin') {
    header("Location: ../login.php");
    exit;
}

$medecinId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT u.*, d.specialite, d.hopital, d.licence_medicale, d.statut
    FROM users u
    LEFT JOIN doctors_info d ON u.id = d.user_id
    WHERE u.id = ? AND u.role = 'medecin'
");
$stmt->execute([$medecinId]);
$medecin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medecin) {
    die("Médecin introuvable !");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Profil Médecin - DocSalam</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body {background:#f0f2f5; font-family:'Heebo',sans-serif;}
    .card {border:none; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
    .profile-pic {width:120px; height:120px; border-radius:50%; object-fit:cover; margin-bottom:5px;}
    .badge-info-custom {background:#17a2b8; color:#fff;}
    .badge-success-custom {background:#28a745; color:#fff;}
    .badge-warning-custom {background:#ffc107; color:#212529;}
    .badge-primary-custom {background:#007bff; color:#fff;}
    .list-group-item i {width:25px;}
    .info-badges span {margin:5px;}
  </style>
</head>
<body class="container py-5">

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card p-4 text-center">
      <!-- Photo -->
      <img src="https://via.placeholder.com/120" alt="Photo" class="profile-pic">
      <h3 class="mb-1"><?= htmlspecialchars($medecin['first_name'].' '.$medecin['last_name']) ?></h3>
      <br>

      <!-- Badges principales -->
      <div class="info-badges mb-3">
        Specialité : <span class="badge badge-info-custom"><?= htmlspecialchars($medecin['specialite'] ?? '-') ?></span>
        Hopital : <span class="badge badge-primary-custom"><?= htmlspecialchars($medecin['hopital'] ?? '-') ?></span>
        N° Réfference : <span class="badge badge-warning-custom"><?= htmlspecialchars($medecin['licence_medicale'] ?? '-') ?></span>
        Statut : <span class="badge badge-success-custom"><?= htmlspecialchars($medecin['statut'] ?? '-') ?></span>
      </div>

      <!-- Infos détaillées -->
      <ul class="list-group list-group-flush text-start mb-3">
        <li class="list-group-item"><i class="fas fa-envelope text-primary"></i> Email : <strong><?= htmlspecialchars($medecin['email']) ?></strong></li>
        <li class="list-group-item"><i class="fas fa-phone text-success"></i> Téléphone : <strong><?= htmlspecialchars($medecin['phone'] ?? '-') ?></strong></li>
        <li class="list-group-item"><i class="fas fa-venus-mars text-danger"></i> Genre : <strong><?= htmlspecialchars($medecin['gender'] ?? '-') ?></strong></li>
        <li class="list-group-item"><i class="fas fa-globe text-info"></i> Pays : <strong><?= htmlspecialchars($medecin['country'] ?? '-') ?></strong></li>
        <li class="list-group-item"><i class="fas fa-city text-warning"></i> Ville : <strong><?= htmlspecialchars($medecin['city'] ?? '-') ?></strong></li>
        <li class="list-group-item"><i class="fas fa-calendar-alt text-secondary"></i> Date d'inscription : <strong><?= htmlspecialchars($medecin['created_at'] ?? '-') ?></strong></li>
      </ul>

      <!-- Bouton modifier -->
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">
        <i class="fas fa-edit"></i> Modifier
      </button>
    </div>
  </div>
</div>

<!-- Modal Modification -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="update_profil.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-edit"></i> Modifier le profil</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" value="<?= $medecinId ?>">
          <div class="mb-3"><label class="form-label">Nom</label><input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($medecin['last_name']) ?>"></div>
          <div class="mb-3"><label class="form-label">Prénom</label><input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($medecin['first_name']) ?>"></div>
          <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($medecin['email']) ?>"></div>
          <div class="mb-3"><label class="form-label">Téléphone</label><input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($medecin['phone'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Spécialité</label><input type="text" class="form-control" name="specialite" value="<?= htmlspecialchars($medecin['specialite'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">N° Agrément</label><input type="text" class="form-control" name="licence_medicale" value="<?= htmlspecialchars($medecin['licence_medicale'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Hôpital</label><input type="text" class="form-control" name="hopital" value="<?= htmlspecialchars($medecin['hopital'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Genre</label><input type="text" class="form-control" name="gender" value="<?= htmlspecialchars($medecin['gender'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Pays</label><input type="text" class="form-control" name="country" value="<?= htmlspecialchars($medecin['country'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Ville</label><input type="text" class="form-control" name="city" value="<?= htmlspecialchars($medecin['city'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Statut</label><input type="text" class="form-control" name="statut" value="<?= htmlspecialchars($medecin['statut'] ?? '') ?>"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
          <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
