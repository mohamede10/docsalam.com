<?php
session_start();
require_once "../config/db.php";

// Vérifie que le médecin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'medecin') {
    header("Location: ../login.php");
    exit;
}

$medecinId = $_SESSION['user_id'];
$medecinName = $_SESSION['name'] ?? 'Médecin';

// Historique des consultations terminées
$stmt = $pdo->prepare("
    SELECT r.id AS rendezvous_id, 
           u.first_name, u.last_name, 
           r.notes AS diagnostic, 
           r.date_rdv, r.heure_rdv
    FROM rendezvous r
    INNER JOIN users u ON r.patient_id = u.id
    WHERE r.medecin_id = ? 
      AND r.statut = 'termine' 
      AND u.role = 'patient'
    ORDER BY r.date_rdv DESC, r.heure_rdv DESC
");
$stmt->execute([$medecinId]);
$historiqueConsultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>DocSalam - Historique des consultations</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

  <style>
    body {font-family: 'Heebo', sans-serif; background: #f8f9fa;}
    .sidebar {height:100vh;background:#198754;color:#fff;padding:20px 0;position:fixed;top:0;left:0;width:230px;}
    .sidebar h4 {text-align:center;margin-bottom:30px;font-weight:bold;}
    .sidebar a {display:block;color:#fff;padding:12px 20px;text-decoration:none;transition:0.3s;}
    .sidebar a.active, .sidebar a:hover {background:#157347;border-radius:8px;}
    .sidebar i {margin-right:8px;}
    .content {margin-left:240px;padding:20px;}
    .header {background:#fff;border-radius:10px;padding:15px 20px;display:flex;align-items:center;justify-content:space-between;margin-bottom:25px;}
    .header .user-info {display:flex;align-items:center;gap:10px;}
    .header img {width:40px;height:40px;border-radius:50%;object-fit:cover;}
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
   <h4><i class="fas fa-user-md"></i> Médecin</h4>
    <a href="dashboard_medecin.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
    <a href="patients_attente.php"><i class="fas fa-users"></i> Rendez-vous</a>
    <a href="patients.php" ><i class="fas fa-users"></i> Patients consultés</a>
    <a href="consultations.php"class="active"><i class="fas fa-file-medical"></i> Consultations</a>
    <a href="profil.php"><i class="fas fa-user-cog"></i> Profil</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>

  <!-- Contenu principal -->
  <div class="content">
    <div class="header">
      <h4 class="mb-0"><i class="fas fa-notes-medical text-success"></i> Historique des consultations</h4>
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

    <!-- Historique des consultations -->
    <div class="card p-3 shadow-sm">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-success text-center">
          <tr>
            <th>#</th>
            <th>Patient</th>
            <th>Date & Heure</th>
            <th>Diagnostic / Notes</th>
          </tr>
        </thead>
        <tbody>
          <?php if($historiqueConsultations): ?>
            <?php foreach($historiqueConsultations as $i => $c): ?>
              <tr>
                <td class="text-center"><?= $i+1 ?></td>
                <td><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($c['date_rdv'].' '.$c['heure_rdv'])) ?></td>
                <td><?= nl2br(htmlspecialchars($c['diagnostic'] ?? 'Aucune note')) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="text-center text-muted">Aucune consultation enregistrée.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
