<?php
session_start();
require_once "../config/db.php";

// Vérifie que le médecin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'medecin') {
    header("Location: ../login.php");
    exit;
}

$medecinId = $_SESSION['user_id'];
$medecinName = $_SESSION['name'];

// Statistiques
// Total rendez-vous
$stmt = $pdo->prepare("SELECT COUNT(*) FROM rendezvous WHERE medecin_id = ?");
$stmt->execute([$medecinId]);
$totalRdv = $stmt->fetchColumn();

// Rendez-vous en attente
$stmt = $pdo->prepare("SELECT COUNT(*) FROM rendezvous WHERE medecin_id = ? AND statut = 'en_attente'");
$stmt->execute([$medecinId]);
$rdvAttente = $stmt->fetchColumn();

// Total patients
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT patient_id) FROM rendezvous WHERE medecin_id = ?");
$stmt->execute([$medecinId]);
$totalPatients = $stmt->fetchColumn();

// Rendez-vous terminés (anciennement consultations passées)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM rendezvous WHERE medecin_id = ? AND statut = 'termine'");
$stmt->execute([$medecinId]);
$totalRdvTermines = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>DocSalam - Dashboard Médecin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

  <style>
    body {font-family: 'Heebo', sans-serif; background:#f8f9fa;}
    .sidebar {height:100vh;background:#198754;color:#fff;padding:20px 0;position:fixed;top:0;left:0;width:230px;}
    .sidebar h4 {text-align:center;margin-bottom:30px;font-weight:bold;}
    .sidebar a {display:block;color:#fff;padding:12px 20px;text-decoration:none;transition:0.3s;}
    .sidebar a:hover, .sidebar a.active {background:#157347;border-radius:8px;}
    .sidebar i{margin-right:8px;}
    .content{margin-left:240px;padding:20px;}
    .card{border:none;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);transition:transform 0.3s, box-shadow 0.3s;}
    .card:hover{transform:translateY(-6px);box-shadow:0 6px 14px rgba(0,0,0,0.15);}
    .header{background:#fff;border-radius:10px;padding:15px 20px;box-shadow:0 3px 8px rgba(0,0,0,0.05);display:flex;align-items:center;justify-content:space-between;margin-bottom:25px;}
    .header .user-info{display:flex;align-items:center;gap:10px;}
    .header img{width:40px;height:40px;border-radius:50%;object-fit:cover;}
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fas fa-user-md"></i> Médecin</h4>
      <a href="dashboard_medecin.php" class="active"><i class="fas fa-tachometer-alt"></i>Tableau de bord</a>
      <a href="patients_attente.php"><i class="fas fa-users"></i> Rendez-vous</a>
    <a href="patients.php"><i class="fas fa-users"></i> Mes Patients</a>
    <a href="consultations.php"><i class="fas fa-file-medical"></i> Consultations</a>
    <a href="profil.php"><i class="fas fa-user-cog"></i> Profil</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>

  <!-- Main Content -->
  <div class="content">

    <!-- Header -->
    <div class="header">
      <h4 class="mb-0">Bienvenue sur votre espace Médecin</h4>
      <div class="user-info">
         <?php
                        // Vérifie si la photo existe sinon image par défaut
                        $photo = !empty($rdv['profile_photo'])
                            ? '../uploads/' . htmlspecialchars($rdv['profile_photo'])
                            : 'https://img.freepik.com/vecteurs-premium/profil-du-medecin-icone-du-service-medical_617655-48.jpg';
                    ?>
                    <img src="<?= $photo ?>" alt="Photo du médecin" class="doc-img ms-3">
        <span><strong><?= htmlspecialchars($medecinName) ?></strong></span>
      </div>
    </div>

    <!-- Alert -->
    <div class="alert alert-success" role="alert">
      👨‍⚕️ Bonjour <strong><?= htmlspecialchars($medecinName) ?></strong>, vous avez <strong><?= $rdvAttente ?></strong> rendez-vous en attente.
    </div>

    <!-- Statistiques -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <i class="fas fa-calendar-check fa-2x text-success mb-2"></i>
          <h6>Rendez-vous Total</h6>
          <h4><?= $totalRdv ?></h4>
        </div>
      </div>
      <div class="col-md-3"> 
        <a href="patients_attente.php" class="text-decoration-none text-dark">
        <div class="card p-3 text-center">
          <i class="fas fa-clock fa-2x text-warning mb-2"></i>
          <h6>Rendez-vous en Attente</h6>
         <h4><?= $rdvAttente ?></h4>
        </div></a>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <i class="fas fa-users fa-2x text-primary mb-2"></i>
          <h6>Patients</h6>
          <h4><?= $totalPatients ?></h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <i class="fas fa-notes-medical fa-2x text-info mb-2"></i>
          <h6>Rendez-vous passés</h6>
          <h4><?= $totalRdvTermines ?></h4>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
