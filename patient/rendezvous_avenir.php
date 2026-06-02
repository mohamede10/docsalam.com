<?php
session_start();
require_once "../config/db.php";

// Vérifie que le patient est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit;
}

$patientId = $_SESSION['user_id'];

// Récupération des rendez-vous à venir + photo du médecin
$stmt = $pdo->prepare("
    SELECT r.id, r.date_rdv, r.heure_rdv, r.statut, r.meet_link,
       u.first_name AS doc_prenom, u.last_name AS doc_nom, 
       u.profile_photo, d.specialite, d.hopital
FROM rendezvous r
JOIN users u ON r.medecin_id = u.id
JOIN doctors_info d ON d.user_id = u.id
WHERE r.patient_id = ? AND r.date_rdv >= CURDATE()
ORDER BY r.date_rdv, r.heure_rdv

");
$stmt->execute([$patientId]);
$rdvs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Rendez-vous à venir - DocSalam</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; font-family: 'Heebo', sans-serif; }
.container { margin-top: 40px; }
.card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: all .3s; }
.card:hover { transform: translateY(-5px); }
.status { font-weight: 600; }
.status.en_attente { color: orange; }
.status.confirme { color: green; }
.status.termine { color: gray; }
.doc-img { width: 90px; height: 90px; object-fit: cover; border-radius: 10px; }

.doc-img {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border-radius: 10px;
  border: 2px solid #e0e0e0;
}


</style>
</head>
<body>
<?php if(isset($_GET['success'])): ?>
  <div class="alert alert-success text-center">✅ Rendez-vous modifié avec succès</div>
<?php endif ?>

    <div class="container">
    <h3 class="mb-4"><i class="fas fa-calendar-day text-success"></i> Rendez-vous à venir <strong class="text-success">DocSalam</strong></h3>

    <?php if ($rdvs): ?>
        <div class="row g-3">
        <?php foreach ($rdvs as $rdv): ?>
    <?php
        // Fusionne la date et l'heure du rendez-vous
        $rdvDateTime = new DateTime($rdv['date_rdv'] . ' ' . $rdv['heure_rdv']);
        $now = new DateTime();

        // Vérifie si le rendez-vous est expiré
        $isExpired = $rdvDateTime < $now;
    ?>
    <div class="col-md-6">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0">Dr. <?= htmlspecialchars($rdv['doc_prenom'] . " " . $rdv['doc_nom']) ?></h5>
                    <small class="text-muted"><?= htmlspecialchars($rdv['specialite']) ?> — <?= htmlspecialchars($rdv['hopital']) ?></small>
                </div>
                <?php
                    $photo = !empty($rdv['profile_photo'])
                        ? '../uploads/' . htmlspecialchars($rdv['profile_photo'])
                        : 'https://img.freepik.com/vecteurs-premium/profil-du-medecin-icone-du-service-medical_617655-48.jpg';
                ?>
                <img src="<?= $photo ?>" alt="Photo du médecin" class="doc-img ms-3">
            </div>

            <p class="mb-1"><strong>Date :</strong> <?= htmlspecialchars($rdv['date_rdv']) ?></p>
            <p class="mb-1"><strong>Heure :</strong> <?= htmlspecialchars(substr($rdv['heure_rdv'], 0, 5)) ?></p>

            <?php if (!empty($rdv['meet_link'])): ?>
                <p class="mb-1">
                    <strong>Lien de téléconsultation :</strong>
                    <a href="<?= $isExpired ? '#' : htmlspecialchars($rdv['meet_link']) ?>" 
                       class="btn btn-sm <?= $isExpired ? 'btn-secondary disabled' : 'btn-outline-primary' ?>" 
                       target="<?= $isExpired ? '_self' : '_blank' ?>" 
                       title="<?= $isExpired ? 'Rendez-vous expiré' : 'Rejoindre la téléconsultation' ?>">
                        <i class="fas fa-video"></i> <?= $isExpired ? 'Expiré' : 'Rejoindre' ?>
                    </a>
                </p>
                <a href="modifier_rdv.php?id=<?= $rdv['id'] ?>" 
                   class="btn btn-sm btn-warning mt-2 <?= $isExpired ? 'disabled' : '' ?>">
                    <i class="fas fa-edit"></i> Modifier le rendez-vous
                </a>
            <?php endif; ?>

            <p class="status <?= htmlspecialchars($rdv['statut']) ?>">
                Statut : 
                <?= $isExpired ? '<span class="text-danger">Expiré</span>' : ucfirst($rdv['statut']) ?>
            </p>
        </div>
    </div>
<?php endforeach; ?>

    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">Aucun rendez-vous à venir.</div>
  <?php endif; ?>

  <div class="mt-4">
    <a href="dashboard_patient.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Retour</a>
  </div>
</div>

</body>
</html>
