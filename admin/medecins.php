<?php
session_start();
require_once "../config/db.php";

try {
    // Récupérer tous les médecins avec infos
    $stmt = $pdo->prepare("
        SELECT u.id, u.first_name, u.last_name, u.email, u.phone, d.specialite, d.statut
        FROM users u
        INNER JOIN doctors_info d ON u.id = d.user_id
        ORDER BY u.created_at DESC
    ");
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Compter les médecins en attente
    $stmt2 = $pdo->prepare("
        SELECT COUNT(*) as nb_attente 
        FROM doctors_info 
        WHERE statut = 'en_attente'
    ");
    $stmt2->execute();
    $nb_attente = $stmt2->fetch(PDO::FETCH_ASSOC)['nb_attente'];

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des Médecins - DocSalam Admin</title>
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
.badge-pending{background:#ffc107;color:#212529;}
.badge-rejete{background:#dc3545;color:#fff;}
.badge-valide{background:#198754;color:#fff;}
</style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fas fa-user-shield"></i> Admin</h4>
    <a href="dashboard_admin.php" ><i class="fas fa-chart-line"></i> Tableau de bord</a>
      <a href="patient.php "><i class="fas fa-users"></i> patients</a>
    <a href="medecins.php" class="active" ><i class="fas fa-user-md"></i> Médecins</a>
    <a href="admin_paiements.php"><i class="fas fa-money-check-alt"></i> Paiements</a>
    <a href="annonces.php"><i class="fas fa-bullhorn"></i> Annonces</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>

<div class="content">
  <div class="header">
    <h4 class="mb-0">Liste des Médecins</h4>
    <div class="user-info">
      <img src="https://via.placeholder.com/40" alt="profil">
      <span><strong>Admin Principal</strong></span>
    </div>
  </div>

  <?php if(isset($_GET['success'])): ?>
  <div id="success-alert" class="alert alert-success">✅ Médecin accepté avec succès !</div>
  <script>
    setTimeout(function() {
      const alert = document.getElementById('success-alert');
      if(alert){ alert.style.display = 'none'; }
    }, 5000);
  </script>
  <?php endif; ?>

  <div class="alert alert-info">
    Vous avez <strong><?= $nb_attente ?></strong> médecin(s) en attente de validation.
  </div>

  <table class="table table-striped table-bordered">
    <thead class="table-success">
      <tr>
        <th>#</th>
        <th>Nom complet</th>
        <th>Spécialité</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Statut</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($doctors as $index => $doctor): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td>Dr. <?= htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']) ?></td>
          <td><?= htmlspecialchars($doctor['specialite']) ?></td>
          <td><?= htmlspecialchars($doctor['email']) ?></td>
          <td><?= htmlspecialchars($doctor['phone'] ?? '-') ?></td>
          <td>
            <?php
              if ($doctor['statut'] === 'en_attente') echo '<span class="badge badge-pending">En attente</span>';
              elseif ($doctor['statut'] === 'valide') echo '<span class="badge badge-valide">Validé</span>';
              elseif ($doctor['statut'] === 'rejete') echo '<span class="badge badge-rejete">Rejeté</span>';
            ?>
          </td>
          <td>
            <a href="detail_medecin.php?id=<?= $doctor['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
            <?php if($doctor['statut'] === 'en_attente'): ?>
              <a href="action_doctor.php?id=<?= $doctor['id'] ?>&action=valider" class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
              <a href="action_doctor.php?id=<?= $doctor['id'] ?>&action=rejeter" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
