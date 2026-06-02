<?php
session_start();
require_once "../config/db.php";

// Vérifier si admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit;
}

try {
    // Récupérer tous les patients avec infos
    $stmt = $pdo->prepare("
        SELECT u.id, u.first_name, u.last_name, u.email, u.phone, u.gender, u.country, u.city, p.dossier_medical, p.antecedents
        FROM users u
        INNER JOIN patients_info p ON u.id = p.user_id
        WHERE u.role = 'patient'
        ORDER BY u.created_at DESC
    ");
    $stmt->execute();
    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Compter les patients total
    $stmt2 = $pdo->prepare("SELECT COUNT(*) as nb_total FROM users WHERE role='patient'");
    $stmt2->execute();
    $nb_total = $stmt2->fetch(PDO::FETCH_ASSOC)['nb_total'];

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des Patients - DocSalam Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<style>
body {font-family:'Heebo', sans-serif; background:#f8f9fa;}
.sidebar{height:100vh;background:#198754;color:#fff;padding:20px 0;position:fixed;top:0;left:0;width:230px;}
.sidebar h4{text-align:center;margin-bottom:30px;font-weight:bold;}
.sidebar a{display:block;color:#fff;padding:12px 20px;text-decoration:none;transition:0.3s;}
.sidebar a:hover,.sidebar a.active{background:#157347;border-radius:8px;}
.sidebar i{margin-right:8px;}
.content{margin-left:240px;padding:20px;}
.header{background:#fff;border-radius:10px;padding:15px 20px;box-shadow:0 3px 8px rgba(0,0,0,0.05);display:flex;align-items:center;justify-content:space-between;margin-bottom:25px;}
.header .user-info{display:flex;align-items:center;gap:10px;}
.header img{width:40px;height:40px;border-radius:50%;object-fit:cover;}
.badge-info{background:#0dcaf0;color:#fff;}
.badge-secondary{background:#6c757d;color:#fff;}
</style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fas fa-user-shield"></i> Admin</h4>
    <a href="dashboard_admin.php" ><i class="fas fa-chart-line"></i> Tableau de bord</a>
      <a href="patient.php "class="active" ><i class="fas fa-users"></i> patients</a>
    <a href="medecins.php"><i class="fas fa-user-md"></i> Médecins</a>
    <a href="patient.php"><i class="fas fa-money-check-alt"></i> Paiements</a>
    <a href="annonces.php"><i class="fas fa-bullhorn"></i> Annonces</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>

<div class="content">
  <div class="header">
    <h4 class="mb-0">Liste des Patients</h4>
    <div class="user-info">
      <img src="https://via.placeholder.com/40" alt="profil">
      <span><strong>Admin Principal</strong></span>
    </div>
  </div>

  <div class="alert alert-info">
    Vous avez <strong><?= $nb_total ?></strong> patient(s) enregistré(s).
  </div>

  <table class="table table-striped table-bordered">
    <thead class="table-success">
      <tr>
        <th>#</th>
        <th>Nom complet</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Genre</th>
        <th>Pays</th>
        <th>Ville</th>
        <th>Dossier Médical</th>
        <th>Antécédents</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($patients as $index => $patient): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></td>
          <td><?= htmlspecialchars($patient['email']) ?></td>
          <td><?= htmlspecialchars($patient['phone'] ?? '-') ?></td>
          <td><?= htmlspecialchars($patient['gender'] ?? '-') ?></td>
          <td><?= htmlspecialchars($patient['country'] ?? '-') ?></td>
          <td><?= htmlspecialchars($patient['city'] ?? '-') ?></td>
          <td><?= htmlspecialchars($patient['dossier_medical'] ?? '-') ?></td>
          <td><?= htmlspecialchars($patient['antecedents'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
