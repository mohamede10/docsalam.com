<?php
session_start();
require_once "../config/db.php";

// Vérifie qu'un patient est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit;
}

$patientId = $_SESSION['user_id'];
$patientName = $_SESSION['name'] ?? 'Patient';

// Récupérer l'historique des actions
$stmt = $pdo->prepare("SELECT action, details, created_at FROM historique_actions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$patientId]);
$historique = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (!$historique) $historique = [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>DocSalam - Historique</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Fonts & Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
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
        table {border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
        thead {background:#0d6efd; color:#fff;}
        tbody tr:hover {background:#f1f1f1;}
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4><i class="fas fa-user"></i> Patient</h4>
    <a href="dashboard_patient.php" class=""><i class="fas fa-calendar"></i> Rendez-vous</a>
    <a href="payments.php"><i class="fas fa-money-bill"></i> Mes paiements</a>
    <a href="historique.php" class="active"><i class="fas fa-calendar-plus"></i> Mes consultations</a>
    <a href="profil.php"><i class="fas fa-user-cog"></i> Profil</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
</div>

    <!-- Main Content -->
    <div class="content">

        <!-- Header -->
        <div class="header">
            <h4 class="mb-0">Historique de vos consultations</h4>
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

        <!-- Tableau Historique -->
        <div class="card p-3">
            <table class="table table-striped table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Détails</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($historique)): ?>
                        <?php foreach($historique as $h): ?>
                        <tr>
                            <td><?= date('d-m-Y H:i', strtotime($h['created_at'])) ?></td>
                            <td><?= htmlspecialchars($h['action']) ?></td>
                            <td><?= htmlspecialchars($h['details']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Aucune action enregistrée.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
