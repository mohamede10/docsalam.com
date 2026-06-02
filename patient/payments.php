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

// Vérifier si un filtre par méthode est appliqué
$methode = $_GET['methode'] ?? '';

// Préparer la requête
if ($methode) {
    $stmt = $pdo->prepare("SELECT montant, methode, statut, created_at 
                           FROM paiements 
                           WHERE user_id = ? AND methode = ? 
                           ORDER BY created_at DESC");
    $stmt->execute([$patientId, $methode]);
} else {
    $stmt = $pdo->prepare("SELECT montant, methode, statut, created_at 
                           FROM paiements 
                           WHERE user_id = ? 
                           ORDER BY created_at DESC");
    $stmt->execute([$patientId]);
}

$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>DocSalam - Paiements</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
.btn-orange {background-color:#ff7a00;border-color:#e56d00;color:#fff;}
.btn-orange:hover {background-color:#e56d00;border-color:#cf6100;color:#fff;}
.filter-buttons {margin-bottom:20px;}
.header {background: #fff; border-radius: 10px; padding: 15px 20px; box-shadow: 0 3px 8px rgba(0,0,0,0.05); display:flex; align-items:center; justify-content:space-between; margin-bottom:25px;}
.header .user-info {display:flex; align-items:center; gap:10px;}
.header img {width:40px; height:40px; border-radius:50%; object-fit:cover;}
.table thead th {background-color:#0d6efd; color:#fff;}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4><i class="fas fa-user"></i> Patient</h4>
    <a href="dashboard_patient.php"><i class="fas fa-calendar"></i> Rendez-vous</a>
    <a href="paiements.php" class="active"><i class="fas fa-money-bill"></i> Mes paiements</a>
    <a href="historique.php"><i class="fas fa-calendar-plus"></i> Mes consultations</a>
    <a href="profil.php"><i class="fas fa-user-cog"></i> Profil</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
</div>

<!-- Main Content -->
<div class="content">

    <!-- Header -->
    <div class="header">
        <h4 class="mb-0"> Historique des paiements</h4>
        <div class="user-info">
            <img src="https://via.placeholder.com/40" alt="profil">
            <span><strong><?= htmlspecialchars($patientName) ?></strong></span>
        </div>
    </div>

    <!-- Méthodes de paiement -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-3 mb-3">
            <div class="card p-4 text-center">
                <i class="fas fa-mobile-alt fa-2x mb-3" style="color: #ff7a00;"></i>
                <h5>Orange Money</h5>
                <p class="text-muted">Payez via mobile money</p>
                <a href="?methode=orange_money" class="btn btn-orange btn-sm">Afficher</a>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-4 text-center">
                <i class="fas fa-mobile-alt fa-2x text-warning mb-3"></i>
                <h5>Mobile MTN</h5>
                <p class="text-muted">Payez via mobile money</p>
                <a href="?methode=mtn_money" class="btn btn-warning btn-sm">Afficher</a>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-4 text-center">
                <i class="fas fa-credit-card fa-2x text-primary mb-3"></i>
                <h5>Carte Visa</h5>
                <p class="text-muted">Compte bancaire</p>
                <a href="?methode=paypal" class="btn btn-primary btn-sm">Afficher</a>
            </div>
        </div>
    </div>

    <!-- Historique -->
    <div class="mt-4">
        <div class="d-flex justify-content-between mb-2 filter-buttons">
            <a href="paiements.php" class="btn btn-success btn-sm"><i class="fas fa-list"></i> Tout afficher</a>
           <!-- Historique <a href="dashboard_patient.php" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Fermer</a> -->  
           </div>

        <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Date</th>
              <th>Méthode</th>
              <th>Montant</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php if($paiements): ?>
              <?php foreach($paiements as $p): ?>
                <tr>
                  <td><?= date('d-m-Y', strtotime($p['created_at'])) ?></td>
                  <td><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $p['methode']))) ?></td>
                  <td><?= number_format($p['montant'], 0, ',', ' ') ?> GNF</td>
                  <td>
                    <?php 
                      if($p['statut'] === 'valide') echo '<span class="badge bg-success">Validé</span>';
                      elseif($p['statut'] === 'echoue') echo '<span class="badge bg-danger">Échoué</span>';
                      else echo '<span class="badge bg-warning">En attente</span>';
                    ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-center">Aucun paiement enregistré pour cette méthode.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
