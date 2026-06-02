<?php
session_start();
require_once "../config/db.php";

// Vérifie qu'un utilisateur est connecté et que c'est un patient
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer les infos du patient
$stmt = $pdo->prepare("SELECT first_name, last_name, email, phone, country, city FROM users WHERE id = ? AND role = 'patient'");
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
    <title>Profil Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; font-family:'Heebo',sans-serif; }
        .card { border:none; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        .profile-pic { width:100px; height:100px; border-radius:50%; object-fit:cover; margin-bottom:15px; }
    </style>
</head>
<body class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 text-center">
                <img src="https://via.placeholder.com/100" alt="Photo" class="profile-pic">
                <h4 class="mb-1"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></h4>
                <p class="text-muted">Patient</p>

                <ul class="list-group list-group-flush text-start mb-3">
                    <li class="list-group-item">
                        <i class="fas fa-envelope text-primary"></i> Email : <strong><?= htmlspecialchars($patient['email']) ?></strong>
                    </li>
                    <li class="list-group-item">
                        <i class="fas fa-phone text-success"></i> Téléphone : <strong><?= htmlspecialchars($patient['phone']) ?></strong>
                    </li>
                    <li class="list-group-item">
                        <i class="fas fa-map-marker-alt text-danger"></i> Adresse : <strong><?= htmlspecialchars($patient['city'] . ', ' . $patient['country']) ?></strong>
                    </li>
                </ul>

                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">
                    <i class="fas fa-edit"></i> Modifier
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Modifier Profil -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="update_profil.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-user-edit"></i> Modifier le profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($patient['first_name']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($patient['last_name']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($patient['email']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($patient['phone']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ville</label>
                            <input type="text" class="form-control" name="city" value="<?= htmlspecialchars($patient['city']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pays</label>
                            <input type="text" class="form-control" name="country" value="<?= htmlspecialchars($patient['country']) ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>