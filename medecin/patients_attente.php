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

// Patients en attente
$stmt = $pdo->prepare("
    SELECT r.id, r.date_rdv, r.heure_rdv, r.notes, r.statut,
           u.first_name, u.last_name, u.phone, u.email,
           u.city AS ville, u.country AS pays
    FROM rendezvous r
    JOIN users u ON r.patient_id = u.id
    WHERE r.medecin_id = ? AND r.statut = 'en_attente'
    ORDER BY r.date_rdv, r.heure_rdv
");
$stmt->execute([$medecinId]);
$patientsAttente = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Patients en attente - DocSalam</title>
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
    .card{border:none;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
    .header{background:#fff;border-radius:10px;padding:15px 20px;box-shadow:0 3px 8px rgba(0,0,0,0.05);display:flex;align-items:center;justify-content:space-between;margin-bottom:25px;}
    .header .user-info{display:flex;align-items:center;gap:10px;}
    .header img{width:40px;height:40px;border-radius:50%;object-fit:cover;}
  </style>
</head>
<body>

 <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fas fa-user-md"></i> Médecin</h4>
      <a href="dashboard_medecin.php" ><i class="fas fa-tachometer-alt"></i>Tableau de bord</a>
      <a href="patients_attente.php"class="active"><i class="fas fa-users"></i> Rendez-vous</a>
    <a href="patients.php"><i class="fas fa-users"></i> Mes Patients</a>
    <a href="consultations.php"><i class="fas fa-file-medical"></i> Consultations</a>
    <a href="profil.php"><i class="fas fa-user-cog"></i> Profil</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>


  <!-- Main Content -->
  <div class="content">

    <!-- Header -->
    <div class="header">
      <h4 class="mb-0">Patients en attente de consultation</h4>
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

    <!-- Tableau des patients -->
    <div class="card p-3">
      <?php if (count($patientsAttente) > 0): ?>
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Nom</th>
              <th>Ville</th>
              <th>Pays</th>
              <th>Date RDV</th>
              <th>Heure RDV</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($patientsAttente as $p): ?>
              <tr>
                <td><?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?></td>
                <td><?= htmlspecialchars($p['ville'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['pays'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['date_rdv']) ?></td>
                <td><?= htmlspecialchars($p['heure_rdv']) ?></td>
                <td>
                  <a href="demarrer_consultation.php?id=<?= $p['id'] ?>" class="btn btn-success btn-sm">
                    <i class="fas fa-play"></i> Démarrer
                  </a>
                  <a href="passer_patient.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-forward"></i> Passer
                  </a>
                  <a href="notifier_patient.php?id=<?= $p['id'] ?>" class="btn btn-info btn-sm">
                    <i class="fas fa-bell"></i> Notifier
                  </a>
                  <!-- Bouton Détails -->
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailsModal<?= $p['id'] ?>">
                    <i class="fas fa-eye"></i> Détails
                  </button>
                </td>
              </tr>

              <!-- Modal Détails -->
              <div class="modal fade" id="detailsModal<?= $p['id'] ?>" tabindex="-1" aria-labelledby="detailsModalLabel<?= $p['id'] ?>" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="detailsModalLabel<?= $p['id'] ?>">Détails du patient</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                      <p><strong>Nom complet:</strong> <?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?></p>
                      <p><strong>Email:</strong> <?= htmlspecialchars($p['email']) ?></p>
                      <p><strong>Téléphone:</strong> <?= htmlspecialchars($p['phone']) ?></p>
                      <p><strong>Ville:</strong> <?= htmlspecialchars($p['ville']) ?></p>
                      <p><strong>Pays:</strong> <?= htmlspecialchars($p['pays']) ?></p>
                      <p><strong>Date RDV:</strong> <?= htmlspecialchars($p['date_rdv']) ?></p>
                      <p><strong>Heure RDV:</strong> <?= htmlspecialchars($p['heure_rdv']) ?></p>
                      <p><strong>Notes / Motif:</strong> <?= htmlspecialchars($p['notes']) ?></p>
                      <p><strong>Statut:</strong> <?= htmlspecialchars($p['statut']) ?></p>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                  </div>
                </div>
              </div>

            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="alert alert-info mb-0">
          Aucun patient en attente pour le moment.
        </div>
      <?php endif; ?>
    </div>

  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
