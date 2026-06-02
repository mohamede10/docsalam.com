<?php
session_start();
require_once "../config/db.php";

// Vérifie que le patient est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit;
}

$patientId = $_SESSION['user_id'];
$patientName = $_SESSION['name'];

// ---- Statistiques Patient ----
// Total rendez-vous
$stmt = $pdo->prepare("SELECT COUNT(*) FROM rendezvous WHERE patient_id = ?");
$stmt->execute([$patientId]);
$totalRdv = $stmt->fetchColumn();

// Rendez-vous à venir
$stmt = $pdo->prepare("SELECT COUNT(*) FROM rendezvous WHERE patient_id = ? AND date_rdv >= CURDATE() AND statut IN ('en_attente','confirme')");
$stmt->execute([$patientId]);
$rdvAVenir = $stmt->fetchColumn();

// Rendez-vous passés (terminés)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM rendezvous WHERE patient_id = ? AND statut = 'termine'");
$stmt->execute([$patientId]);
$totalRdvTermines = $stmt->fetchColumn();

// Paiements (si table paiements existe)
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM paiements WHERE user_id = ?");
    $stmt->execute([$patientId]);
    $totalPaiements = $stmt->fetchColumn();
} catch (Exception $e) {
    $totalPaiements = 0;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>DocSalam - Dashboard Patient</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">

<!-- Bootstrap / Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<style>
body {font-family: 'Heebo', sans-serif; background: #f8f9fa;}
.sidebar {height: 100vh; background: #0d6efd; color: #fff; padding: 20px 0; position: fixed; top: 0; left: 0; width: 230px;}
.sidebar h4 {text-align: center; margin-bottom: 30px; font-weight: bold;}
.sidebar a {display: block; color: #fff; padding: 12px 20px; text-decoration: none; transition: 0.3s;}
.sidebar a:hover, .sidebar a.active {background: #0b5ed7; border-radius: 8px;}
.sidebar i {margin-right: 8px;}
.content {margin-left: 240px; padding: 20px;}
.card {border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;}
.card:hover {transform: translateY(-6px); box-shadow: 0 6px 14px rgba(0,0,0,0.15);}
.header {background: #fff; border-radius: 10px; padding: 15px 20px; box-shadow: 0 3px 8px rgba(0,0,0,0.05); display:flex; align-items:center; justify-content:space-between; margin-bottom:25px;}
.header .user-info {display:flex; align-items:center; gap:10px;}
.header img {width:40px; height:40px; border-radius:50%; object-fit:cover;}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4><i class="fas fa-user"></i> Patient</h4>
    <a href="#" class="active"><i class="fas fa-calendar"></i> Rendez-vous</a>
    <a href="payments.php"><i class="fas fa-money-bill"></i> Mes paiements</a>
    <a href="historique.php"><i class="fas fa-calendar-plus"></i> Mes consultations</a>
    <a href="profil.php"><i class="fas fa-user-cog"></i> Profil</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
</div>

<!-- Main Content -->
<div class="content">

    <!-- Header -->
    <div class="header">
        <h4 class="mb-0">Bienvenue sur votre espace Patient <strong class="text-success">DocSalam</strong></h4>
        <div class="user-info">
             <?php
                        // Vérifie si la photo existe sinon image par défaut
                        $photo = !empty($rdv['profile_photo'])
                            ? '../uploads/' . htmlspecialchars($rdv['profile_photo'])
                            : 'https://img.freepik.com/vecteurs-premium/profil-du-medecin-icone-du-service-medical_617655-48.jpg';
                    ?>
                    <img src="<?= $photo ?>" alt="Photo du médecin" class="doc-img ms-3">
            <span><strong><?= htmlspecialchars($patientName) ?></strong></span>
        </div>
    </div>

    <!-- Alert -->
    <div class="alert alert-primary" role="alert">
        👋 Bonjour <strong><?= htmlspecialchars($patientName) ?></strong>, vous avez <strong><?= $rdvAVenir ?></strong> rendez-vous(s) prévu(s).
    </div>

    <!-- Statistiques -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                <h6>Rendez-vous Total</h6>
                <h4><?= $totalRdv ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <a href="rendezvous_avenir.php" class="text-decoration-none text-dark">
                <div class="card p-3 text-center">
                    <i class="fas fa-calendar-day fa-2x text-success mb-2"></i>
                    <h6>Rendez-vous à venir</h6>
                    <h4><?= $rdvAVenir ?></h4>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <i class="fas fa-notes-medical fa-2x text-warning mb-2"></i>
                <h6>Rendez-vous passés</h6>
                <h4><?= $totalRdvTermines ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <i class="fas fa-money-bill-wave fa-2x text-info mb-2"></i>
                <h6>Paiements effectués</h6>
                <h4><?= $totalPaiements ?></h4>
            </div>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
