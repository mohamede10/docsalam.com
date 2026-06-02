<?php
session_start();
require_once "../config/db.php";

// Vérifie qu'un utilisateur est connecté et que c'est un patient
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer toutes les infos du patient
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'patient'");
$stmt->execute([$user_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Patient introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil Patient - DocSalam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {background:#f0f2f5; font-family:'Heebo',sans-serif;}
        .card {border:none; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
        .profile-pic {width:120px; height:120px; border-radius:50%; object-fit:cover; margin-bottom:15px;}
        .list-group-item i {width:25px;}
        .badge-primary-custom {background:#007bff; color:#fff; margin:2px;}
        
    </style>
</head>
<body class="container py-5">

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 text-center">
                <?php
                        // Vérifie si la photo existe sinon image par défaut
                        $photo = !empty($rdv['profile_photo'])
                            ? '../uploads/' . htmlspecialchars($rdv['profile_photo'])
                            : 'https://img.freepik.com/vecteurs-premium/profil-du-medecin-icone-du-service-medical_617655-48.jpg';
                    ?>
                    <img src="<?= $photo ?>" alt="Photo du médecin" class="doc-img ms-3">
            <h3 class="mb-1"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></h3>
          

            <!-- Badges exemple -->
            <div class="mb-3">
                Statut : <span class="badge badge-primary-custom">Inscrit</span>
                Genre : <span class="badge badge-primary-custom"><?= htmlspecialchars($patient['gender'] ?? '-') ?></span>
            </div>

            <!-- Infos détaillées -->
            <ul class="list-group list-group-flush text-start mb-3">
                <li class="list-group-item"><i class="fas fa-envelope text-primary"></i> Email : <strong><?= htmlspecialchars($patient['email']) ?></strong></li>
                <li class="list-group-item"><i class="fas fa-phone text-success"></i> Téléphone : <strong><?= htmlspecialchars($patient['phone'] ?? '-') ?></strong></li>
                <li class="list-group-item"><i class="fas fa-globe text-info"></i> Pays : <strong><?= htmlspecialchars($patient['country'] ?? '-') ?></strong></li>
                <li class="list-group-item"><i class="fas fa-city text-warning"></i> Ville : <strong><?= htmlspecialchars($patient['city'] ?? '-') ?></strong></li>
                <li class="list-group-item"><i class="fas fa-calendar-alt text-secondary"></i> Date d'inscription : <strong><?= htmlspecialchars($patient['created_at'] ?? '-') ?></strong></li>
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
      <form action="update_patient.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-edit"></i> Modifier le profil</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" value="<?= $user_id ?>">
          <div class="mb-3"><label class="form-label">Nom</label><input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($patient['last_name']) ?>"></div>
          <div class="mb-3"><label class="form-label">Prénom</label><input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($patient['first_name']) ?>"></div>
          <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($patient['email']) ?>"></div>
          <div class="mb-3"><label class="form-label">Téléphone</label><input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($patient['phone'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Pays</label><input type="text" class="form-control" name="country" value="<?= htmlspecialchars($patient['country'] ?? '') ?>"></div>
          <div class="mb-3"><label class="form-label">Ville</label><input type="text" class="form-control" name="city" value="<?= htmlspecialchars($patient['city'] ?? '') ?>"></div>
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
