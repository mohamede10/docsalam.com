<?php
session_start();
require_once "../config/db.php"; // ajuste le chemin si nécessaire

// Vérifie que l'admin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Récupérer le nom de l'admin
$adminName = $_SESSION['name'];

// --- Statistiques ---

// Médecins en attente
$stmt = $pdo->query("
    SELECT COUNT(*) 
    FROM users u 
    JOIN doctors_info d ON u.id = d.user_id 
    WHERE u.role = 'medecin' AND d.statut = 'en_attente'
");
$medecinsEnAttente = $stmt->fetchColumn();

// Médecins validés
$stmt = $pdo->query("
    SELECT COUNT(*) 
    FROM users u 
    JOIN doctors_info d ON u.id = d.user_id 
    WHERE u.role = 'medecin' AND d.statut = 'valide'
");
$medecinsValides = $stmt->fetchColumn();

// Total patients (dans users avec role = patient)
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'patient'");
$patientsTotal = $stmt->fetchColumn();

// Total utilisateurs (table users)
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$usersTotal = $stmt->fetchColumn();

// Total paiements (si tu as une table payments)
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM payments");
    $paiementsTotal = $stmt->fetchColumn();
} catch (Exception $e) {
    $paiementsTotal = 0; // Si la table n'existe pas encore
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>DocSalam - Dashboard Admin</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

  <style>
    body {font-family: 'Heebo', sans-serif; background: #f8f9fa;}
    /* Sidebar */
    .sidebar{height:100vh;background:#198754;color:#fff;padding:20px 0;position:fixed;top:0;left:0;width:230px;}
    .sidebar h4{text-align:center;margin-bottom:30px;font-weight:bold;}
    .sidebar a{display:block;color:#fff;padding:12px 20px;text-decoration:none;transition:0.3s;}
    .sidebar a:hover,.sidebar a.active{background:#157347;border-radius:8px;}
    .sidebar i{margin-right:8px;}
    /* Content */
    .content{margin-left:240px;padding:20px;}
    .card{border:none;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);transition:transform 0.3s, box-shadow 0.3s;}
    .card:hover{transform:translateY(-6px);box-shadow:0 6px 14px rgba(0,0,0,0.15);}
    /* Header */
    .header{background:#fff;border-radius:10px;padding:15px 20px;box-shadow:0 3px 8px rgba(0,0,0,0.05);display:flex;align-items:center;justify-content:space-between;margin-bottom:25px;}
    .header .user-info{display:flex;align-items:center;gap:10px;}
    .header img{width:40px;height:40px;border-radius:50%;object-fit:cover;}
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fas fa-user-shield"></i> Admin</h4>
    <a href="#" class="active"><i class="fas fa-chart-line"></i> Tableau de bord</a>
    <a href="patient.php"><i class="fas fa-users"></i> patients</a>
    <a href="medecins.php"><i class="fas fa-user-md"></i> Médecins</a>
    <a href="admin_paiements.php"><i class="fas fa-money-check-alt"></i> Paiements</a>
    <a href="annonces.php"><i class="fas fa-bullhorn"></i> Annonces</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>

  <!-- Main Content -->
  <div class="content">

    <!-- Header -->
    <div class="header">
      <h4 class="mb-0">Tableau de bord Administrateur</h4>
      <div class="user-info">
            <?php
                        // Vérifie si la photo existe sinon image par défaut
                        $photo = !empty($rdv['profile_photo'])
                            ? '../uploads/' . htmlspecialchars($rdv['profile_photo'])
                            : 'https://img.freepik.com/vecteurs-premium/profil-du-medecin-icone-du-service-medical_617655-48.jpg';
                    ?>
                    <img src="<?= $photo ?>" alt="Photo du médecin" class="doc-img ms-3">
        <span><strong><?= htmlspecialchars($adminName) ?></strong></span>
      </div>
    </div>

    <!-- Alert -->
    <div class="alert alert-info" role="alert">
      Bonjour <strong><?= htmlspecialchars($adminName) ?></strong>, vous avez 
      <strong><?= $medecinsEnAttente ?></strong> nouveaux médecins en attente de validation.
    </div>

    <!-- Statistiques -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card p-3 text-center bg-white">
          <i class="fas fa-user-md fa-2x text-primary mb-2"></i>
          <h5>Médecins Validés</h5>
          <h3><?= $medecinsValides ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <a href="medecins.php" class="text-decoration-none text-dark">
        <div class="card p-3 text-center bg-white">
          <i class="fas fa-user-clock fa-2x text-warning mb-2"></i>
          <h5>En Attente</h5>
          <h3><?= $medecinsEnAttente ?></h3>
        </div></a>
      </div>
      <div class="col-md-3">
         <a href="patient.php" class="text-decoration-none text-dark">
        <div class="card p-3 text-center bg-white">
          <i class="fas fa-users fa-2x text-success mb-2"></i>
          <h5>Patients</h5>
          <h3><?= $patientsTotal ?></h3>
        </div></a>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center bg-white">
          <i class="fas fa-user-shield fa-2x text-secondary mb-2"></i>
          <h5>Utilisateurs</h5>
          <h3><?= $usersTotal ?></h3>
        </div>
      </div>
      
    </div>

  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>