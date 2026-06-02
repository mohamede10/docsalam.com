<?php
session_start();
require_once "../config/db.php";

// Vérifie que l'admin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Filtrage optionnel par méthode de paiement
$methode = $_GET['methode'] ?? '';

if ($methode) {
    $stmt = $pdo->prepare("
        SELECT p.id, p.montant, p.methode, p.statut, p.created_at,
               u.first_name, u.last_name, u.email, u.phone
        FROM paiements p
        JOIN users u ON p.user_id = u.id
        WHERE p.methode = ?
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$methode]);
} else {
    $stmt = $pdo->query("
        SELECT p.id, p.montant, p.methode, p.statut, p.created_at,
               u.first_name, u.last_name, u.email, u.phone
        FROM paiements p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC
    ");
}

$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>DocSalam - Paiements (Admin)</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap / Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<style>
body {font-family: 'Heebo', sans-serif; background: #f8f9fa;}
  .sidebar{height:100vh;background:#198754;color: #fff; padding: 20px 0; position: fixed; top: 0; left: 0; width: 230px;}
.sidebar h4 {text-align: center; margin-bottom: 30px; font-weight: bold;}
.sidebar a {display: block; color: #ccc; padding: 12px 20px; text-decoration: none; transition: 0.3s;}
.sidebar a:hover,.sidebar a.active{background:#157347;border-radius:8px;}
.content {margin-left: 240px; padding: 20px;}
.table thead th {background-color:#0d6efd; color:#fff;}
.card {border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);}
</style>
</head>
<body>

<!-- Sidebar -->
 <div class="sidebar">
    <h4><i class="fas fa-user-shield"></i> Admin</h4>
    <a href="dashboard_admin.php" ><i class="fas fa-chart-line"></i> Tableau de bord</a>
      <a href="patient.php "><i class="fas fa-users"></i> patients</a>
    <a href="medecins.php" ><i class="fas fa-user-md"></i> Médecins</a>
    <a href="admin_paiements.php"class="active" ><i class="fas fa-money-check-alt"></i> Paiements</a>
    <a href="annonces.php"><i class="fas fa-bullhorn"></i> Annonces</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>

<!-- Contenu principal -->
<div class="content">
  <h3 class="mb-4"><i class="fas fa-credit-card text-primary"></i> Liste des paiements</h3>

  <!-- Filtres -->
  <div class="mb-3">
    <a href="admin_paiements.php" class="btn btn-secondary btn-sm"><i class="fas fa-list"></i> Tous</a>
    <a href="?methode=orange_money" class="btn btn-warning btn-sm"><i class="fas fa-mobile-alt"></i> Orange Money</a>
    <a href="?methode=mtn_money" class="btn btn-success btn-sm"><i class="fas fa-signal"></i> MTN Money</a>
    <a href="?methode=paypal" class="btn btn-info btn-sm"><i class="fas fa-credit-card"></i> Carte Visa</a>
  </div>

  <!-- Table -->
  <div class="table-responsive card p-3">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Patient</th>
          <th>Email</th>
          <th>Méthode</th>
          <th>Montant</th>
          <th>Statut</th>
          <th>Date</th>
          <th>Détail</th>
        </tr>
      </thead>
      <tbody>
        <?php if($paiements): ?>
          <?php foreach($paiements as $i => $p): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?></td>
              <td><?= htmlspecialchars($p['email']) ?></td>
              <td><?= ucfirst(str_replace('_', ' ', $p['methode'])) ?></td>
              <td><?= number_format($p['montant'],0,',',' ') ?> GNF</td>
              <td>
                <?php 
                  if($p['statut']==='valide') echo '<span class="badge bg-success">Validé</span>';
                  elseif($p['statut']==='echoue') echo '<span class="badge bg-danger">Échoué</span>';
                  else echo '<span class="badge bg-warning text-dark">En attente</span>';
                ?>
              </td>
              <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
              <td>
                <button class="btn btn-sm btn-outline-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#detailModal"
                        data-nom="<?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?>"
                        data-email="<?= htmlspecialchars($p['email']) ?>"
                        data-phone="<?= htmlspecialchars($p['phone']) ?>"
                        data-methode="<?= ucfirst(str_replace('_', ' ', $p['methode'])) ?>"
                        data-montant="<?= number_format($p['montant'],0,',',' ') ?> GNF"
                        data-statut="<?= ucfirst($p['statut']) ?>"
                        data-date="<?= date('d/m/Y H:i', strtotime($p['created_at'])) ?>">
                  <i class="fas fa-eye"></i>
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center text-muted">Aucun paiement trouvé.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Détail Paiement -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-info-circle"></i> Détail du paiement</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Patient :</strong> <span id="detailNom"></span></p>
        <p><strong>Email :</strong> <span id="detailEmail"></span></p>
        <p><strong>Téléphone :</strong> <span id="detailPhone"></span></p>
        <hr>
        <p><strong>Méthode :</strong> <span id="detailMethode"></span></p>
        <p><strong>Montant :</strong> <span id="detailMontant"></span></p>
        <p><strong>Statut :</strong> <span id="detailStatut"></span></p>
        <p><strong>Date :</strong> <span id="detailDate"></span></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Remplir la modale dynamiquement
const modal = document.getElementById('detailModal');
modal.addEventListener('show.bs.modal', event => {
  const button = event.relatedTarget;
  document.getElementById('detailNom').textContent = button.dataset.nom;
  document.getElementById('detailEmail').textContent = button.dataset.email;
  document.getElementById('detailPhone').textContent = button.dataset.phone;
  document.getElementById('detailMethode').textContent = button.dataset.methode;
  document.getElementById('detailMontant').textContent = button.dataset.montant;
  document.getElementById('detailStatut').textContent = button.dataset.statut;
  document.getElementById('detailDate').textContent = button.dataset.date;
});
</script>

</body>
</html>
