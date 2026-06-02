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

// Sélectionner uniquement les patients déjà consultés (rendez-vous terminés)
$stmt = $pdo->prepare("
    SELECT DISTINCT u.id, u.first_name, u.last_name, u.gender, u.phone,
           MAX(r.date_rdv) AS derniere_consultation
    FROM users u
    INNER JOIN rendezvous r ON u.id = r.patient_id
    WHERE u.role = 'patient' AND r.medecin_id = ? AND r.statut = 'termine'
    GROUP BY u.id
    ORDER BY derniere_consultation DESC
");
$stmt->execute([$medecinId]);
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Patients déjà consultés - DocSalam</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

  <!-- Barre latérale -->
  <div class="sidebar">
    <h4><i class="fas fa-user-md"></i> Médecin</h4>
    <a href="dashboard_medecin.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
    <a href="patients_attente.php"><i class="fas fa-users"></i> Rendez-vous</a>
    <a href="patients_consultes.php" class="active"><i class="fas fa-users"></i> Patients consultés</a>
    <a href="consultations.php"><i class="fas fa-file-medical"></i> Consultations</a>
    <a href="profil.php"><i class="fas fa-user-cog"></i> Profil</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>

  <!-- Contenu principal -->
  <div class="content">
    <div class="header">
      <h4 class="mb-0"><i class="fas fa-user-check text-success"></i> Patients déjà consultés</h4>
      <div class="user-info">
        <?php
          // Vérifie si la photo du médecin existe sinon image par défaut
          $photo = !empty($_SESSION['photo'])
              ? '../uploads/' . htmlspecialchars($_SESSION['photo'])
              : 'https://img.freepik.com/vecteurs-premium/profil-du-medecin-icone-du-service-medical_617655-48.jpg';
        ?>
        <img src="<?= $photo ?>" alt="Photo du médecin">
        <span><strong><?= htmlspecialchars($medecinName) ?></strong></span>
      </div>
    </div>

    <div class="card p-3 shadow-sm">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-success text-center">
          <tr>
            <th>#</th>
            <th>Nom complet</th>
            <th>Sexe</th>
            <th>Téléphone</th>
            <th>Dernière consultation</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if($patients): ?>
            <?php foreach($patients as $i => $p): ?>
              <tr>
                <td class="text-center"><?= $i+1 ?></td>
                <td><?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?></td>
                <td><?= $p['gender'] === 'male' ? 'Masculin' : ($p['gender'] === 'female' ? 'Féminin' : '-') ?></td>
                <td><?= htmlspecialchars($p['phone'] ?? '-') ?></td>
                <td><?= $p['derniere_consultation'] ? date('d/m/Y', strtotime($p['derniere_consultation'])) : '-' ?></td>
                <td class="text-center">
                  <a href="document_patient.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-info">
                    <i class="fas fa-file-medical"></i> Voir dossier
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">Aucun patient déjà consulté.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
