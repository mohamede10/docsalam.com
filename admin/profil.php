<?php
session_start();
require_once "../config/db.php";

// Vérifie que l'admin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$adminId = $_SESSION['user_id'];

// Récupérer les infos de l'admin
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'admin'");
$stmt->execute([$adminId]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    die("Admin introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>DocSalam - Profil Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body {background:#f0f2f5; font-family:'Heebo',sans-serif;}
    .card {border:none; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
    .profile-pic {width:120px; height:120px; border-radius:50%; object-fit:cover; margin-bottom:15px;}
    .list-group-item i {width:25px;}
  </style>
</head>
<body class="container py-5">

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 text-center">
            <img src="https://via.placeholder.com/120" alt="Photo" class="profile-pic">
            <h3 class="mb-1"><?= htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']) ?></h3>
            <p class="text-muted">Administrateur</p>

            <ul class="list-group list-group-flush text-start mb-3">
                <li class="list-group-item"><i class="fas fa-envelope text-primary"></i> Email : <strong><?= htmlspecialchars($admin['email']) ?></strong></li>
                <li class="list-group-item"><i class="fas fa-phone text-success"></i> Téléphone : <strong><?= htmlspecialchars($admin['phone'] ?? '-') ?></strong></li>
                <li class="list-group-item"><i class="fas fa-globe text-info"></i> Pays : <strong><?= htmlspecialchars($admin['country'] ?? '-') ?></strong></li>
                <li class="list-group-item"><i class="fas fa-city text-warning"></i> Ville : <strong><?= htmlspecialchars($admin['city'] ?? '-') ?></strong></li>
                <li class="list-group-item"><i class="fas fa-user-shield text-danger"></i> Rôle : <strong>Super Admin</strong></li>
                <li class="list-group-item"><i class="fas fa-calendar-alt text-secondary"></i> Date création : <strong><?= htmlspecialchars($admin['created_at'] ?? '-') ?></strong></li>
            </ul>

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
      <form action="update_admin.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-edit"></i> Modifier le profil</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" value="<?= $adminId ?>">

          <div class="mb-3"><label class="form-label">Nom</label>
            <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($admin['last_name']) ?>"></div>

          <div class="mb-3"><label class="form-label">Prénom</label>
            <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($admin['first_name']) ?>"></div>

          <div class="mb-3"><label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($admin['email']) ?>"></div>

          <div class="mb-3"><label class="form-label">Téléphone</label>
            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($admin['phone'] ?? '') ?>"></div>

          <div class="mb-3"><label class="form-label">Pays</label>
            <input type="text" class="form-control" name="country" value="<?= htmlspecialchars($admin['country'] ?? '') ?>"></div>

          <div class="mb-3"><label class="form-label">Ville</label>
            <input type="text" class="form-control" name="city" value="<?= htmlspecialchars($admin['city'] ?? '') ?>"></div>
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
