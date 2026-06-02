<?php
session_start();
require_once "../config/db.php";

// Vérifier si un ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Médecin introuvable.");
}
$doctor_id = intval($_GET['id']);

// Récupérer les infos du médecin
$sql = "
    SELECT u.id, u.first_name, u.last_name, u.email, u.phone, u.gender, u.country, u.city,
           d.specialite, d.hopital, d.licence_medicale, d.photo, d.statut
    FROM users u
    JOIN doctors_info d ON u.id = d.user_id
    WHERE u.id = :id AND d.statut = 'valide'
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $doctor_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    die("Médecin non trouvé ou non validé.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Profil du Dr <?= htmlspecialchars($doctor['first_name']." ".$doctor['last_name']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Segoe UI", Roboto, Arial, sans-serif; }
    .profile-card {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .profile-header {
      background: #0d6efd;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .profile-photo {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid #fff;
      margin-top: -90px;
      background: #f8f9fa;
    }
  </style>
</head>
<body>

<div class="profile-card">
  <div class="profile-header">
    <h2>Dr. <?= htmlspecialchars($doctor['first_name']." ".$doctor['last_name']) ?></h2>
    <p><?= htmlspecialchars($doctor['specialite']) ?></p>
  </div>
  <div class="text-center">
    <img src="<?= htmlspecialchars($doctor['photo'] ?? 'uploads/default_doctor.png') ?>" 
         alt="Photo du médecin" class="profile-photo">
  </div>
  <div class="p-4">
    <h5 class="mb-3">Informations générales</h5>
    <ul class="list-group mb-4">
      <li class="list-group-item"><strong>Nom :</strong> <?= htmlspecialchars($doctor['first_name']." ".$doctor['last_name']) ?></li>
      <li class="list-group-item"><strong>Spécialité :</strong> <?= htmlspecialchars($doctor['specialite']) ?></li>
      <li class="list-group-item"><strong>Hôpital :</strong> <?= htmlspecialchars($doctor['hopital'] ?? "Non renseigné") ?></li>
      <li class="list-group-item"><strong>Licence médicale :</strong> <?= htmlspecialchars($doctor['licence_medicale'] ?? "Non renseignée") ?></li>
      <li class="list-group-item"><strong>Sexe :</strong> <?= $doctor['gender']=="male"?"Homme":"Femme" ?></li>
      <li class="list-group-item"><strong>Pays :</strong> <?= htmlspecialchars($doctor['country'] ?? "Inconnu") ?></li>
      <li class="list-group-item"><strong>Ville :</strong> <?= htmlspecialchars($doctor['city'] ?? "Inconnue") ?></li>
      <li class="list-group-item"><strong>Téléphone :</strong> <?= htmlspecialchars($doctor['phone'] ?? "Non renseigné") ?></li>
      <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($doctor['email']) ?></li>
    </ul>

    <div class="text-center">
      <a href="../rdv.php" class="btn btn-primary btn-lg">
        Fermer
      </a>
    </div>
  </div>
</div>

</body>
</html>
