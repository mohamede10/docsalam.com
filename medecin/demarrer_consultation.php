<?php
session_start();
require_once "../config/db.php";

// Vérifie que le médecin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'medecin') {
    header("Location: ../login.php");
    exit;
}

$medecinId = $_SESSION['user_id'];

// Vérifie que l’ID du rendez-vous est fourni
if (!isset($_GET['id'])) {
    die("<div style='padding:20px;color:red;'>Erreur : aucun rendez-vous sélectionné.</div>");
}
$rendezvousId = $_GET['id'];

// 🔹 Récupération des infos du patient via le rendez-vous
$stmt = $pdo->prepare("
    SELECT 
        u.id AS patient_id, 
        u.first_name, u.last_name, u.phone, u.gender,
        r.notes AS motif, r.date_rdv, r.heure_rdv, r.meet_link,
        pi.antecedents
    FROM rendezvous r
    INNER JOIN users u ON r.patient_id = u.id
    LEFT JOIN patients_info pi ON pi.user_id = u.id
    WHERE r.id = ? AND r.medecin_id = ?
");
$stmt->execute([$rendezvousId, $medecinId]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("<div style='padding:20px;color:red;'>Aucun patient trouvé pour ce rendez-vous.</div>");
}

// Si pas d’âge enregistré, afficher "Non précisé"
$age = 'Non précisé';

// ✅ Récupération du lien depuis la base (PAS de régénération)
$visioLink = $patient['meet_link'];

// Si le lien n’existe pas encore, on en crée un et on l’enregistre
if (empty($visioLink)) {
    $roomCode = md5($patient['patient_id'] . $medecinId . $rendezvousId . time());
    $visioLink = "https://meet.jit.si/DocSalam_" . substr($roomCode, 0, 12);
    $update = $pdo->prepare("UPDATE rendezvous SET meet_link = ? WHERE id = ?");
    $update->execute([$visioLink, $rendezvousId]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Démarrer Consultation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; text-align: justify; }
    .section-title { font-weight:bold; color:#198754; margin-top:25px; text-align:left; }
    .card { border:none; box-shadow:0 4px 10px rgba(0,0,0,0.1); border-radius:12px; text-align: justify; }
    .visio-box { background:#f1f8ff; border:1px solid #cce5ff; border-radius:12px; padding:20px; }
    p, td, th, textarea, input { text-align: justify; }
    a.btn-visio { background:#0b57d0; color:white; border:none; }
    a.btn-visio:hover { background:#0948b3; }
  </style>
</head>
<body class="container py-4">
  <div class="row g-4">
    <div class="col-md-12">
      <div class="card p-4">
        <h3 class="mb-4">🩺 Consultation médicale</h3>

        <!-- Infos Patient + Jitsi intégrée -->
        <div class="card p-4 mb-4">
          <div class="row align-items-start">
            <!-- Partie gauche : infos patient -->
            <div class="col-md-6 border-end">
              <h5 class="section-title"><i class="fas fa-user text-success me-2"></i> Informations du patient</h5>
              <p><strong>Nom :</strong> <?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></p>
              <p><strong>Âge :</strong> <?= htmlspecialchars($age) ?></p>
              <p><strong>Sexe :</strong> <?= $patient['gender'] === 'male' ? 'Masculin' : ($patient['gender'] === 'female' ? 'Féminin' : '-') ?></p>
              <p><strong>Téléphone :</strong> <?= htmlspecialchars($patient['phone'] ?? '-') ?></p>
              <p><strong>Motif :</strong> <?= htmlspecialchars($patient['motif'] ?? 'Non spécifié') ?></p>
              <p><strong>Date du rendez-vous :</strong> <?= date('d/m/Y H:i', strtotime($patient['date_rdv'].' '.$patient['heure_rdv'])) ?></p>
              <p><strong>Lien Jitsi :</strong> 
                <input type="text" class="form-control mt-2" value="<?= htmlspecialchars($visioLink) ?>" readonly>
              </p>
            </div>

            <!-- Partie droite : Jitsi intégrée -->
            <div class="col-md-6 text-center">
              <div class="visio-box">
                <h5 class="section-title"><i class="fas fa-video text-primary me-2"></i> Téléconsultation en ligne</h5>
                <iframe allow="camera; microphone; fullscreen; display-capture"
                        src="<?= htmlspecialchars($visioLink) ?>" 
                        style="width:100%; height:400px; border-radius:12px;">
                </iframe>
                <p class="mt-3">
                  <a href="<?= htmlspecialchars($visioLink) ?>" target="_blank" class="btn btn-visio">
                    <i class="fas fa-external-link-alt me-1"></i> Ouvrir dans un autre onglet
                  </a>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Formulaire Consultation -->
        <form action="generer_document.php" method="POST">
          <input type="hidden" name="rendezvous_id" value="<?= $rendezvousId ?>">
          <input type="hidden" name="patient_id" value="<?= $patient['patient_id'] ?>">
          <input type="hidden" name="nom_patient" value="<?= htmlspecialchars($patient['first_name'].' '.$patient['last_name']) ?>">
          <input type="hidden" name="age" value="<?= htmlspecialchars($age) ?>">

          <!-- Antécédents -->
          <h5 class="section-title">📋 Antécédents médicaux</h5>
          <textarea class="form-control mb-3" name="antecedents" rows="2" placeholder="Ex : Diabète, Allergies..."><?= htmlspecialchars($patient['antecedents'] ?? '') ?></textarea>

          <!-- Signes vitaux -->
          <h5 class="section-title">❤️ Signes vitaux</h5>
          <div class="row mb-3">
            <div class="col-md-3"><input type="text" class="form-control" name="temperature" placeholder="Température (°C)"></div>
            <div class="col-md-3"><input type="text" class="form-control" name="tension" placeholder="Tension (mmHg)"></div>
            <div class="col-md-3"><input type="text" class="form-control" name="poids" placeholder="Poids (kg)"></div>
            <div class="col-md-3"><input type="text" class="form-control" name="taille" placeholder="Taille (cm)"></div>
          </div>

          <!-- Examen clinique -->
          <h5 class="section-title">🩻 Examen clinique</h5>
          <textarea class="form-control mb-3" name="examen" rows="3"></textarea>

          <!-- Diagnostic -->
          <h5 class="section-title">⚕️ Diagnostic</h5>
          <textarea class="form-control mb-3" name="diagnostic" rows="3" required></textarea>

          <!-- Recommandations -->
          <h5 class="section-title">💡 Recommandations</h5>
          <textarea class="form-control mb-3" name="recommandations" rows="3"></textarea>

          <!-- Ordonnance -->
          <h5 class="section-title">💊 Ordonnance</h5>
          <table class="table table-bordered" id="ordonnanceTable">
            <thead>
              <tr>
                <th>Médicament</th>
                <th>Posologie</th>
                <th>Durée</th>
                <th>Action</th>

              </tr>
            </thead>
            <tbody>
              <tr>
                <td><input type="text" class="form-control" name="medicament[]"></td>
                <td><input type="text" class="form-control" name="posologie[]"></td>
                <td><input type="text" class="form-control" name="duree[]"></td>
              </tr>
            </tbody>
          </table>
          <button type="button" class="btn btn-sm btn-info mb-3" onclick="addRow()">➕ Ajouter Médicament</button>

          <!-- Médecin -->
          <h5 class="section-title">👨‍⚕️ Médecin</h5>
          <input type="text" class="form-control mb-3" name="medecin" value="<?= htmlspecialchars($_SESSION['name'] ?? 'Médecin') ?>" readonly>

          <!-- Boutons -->
          <button type="submit" class="btn btn-success">✅ Enregistrer & Générer PDF</button>
          <a href="consultations.php" class="btn btn-secondary">Annuler</a>
        </form>
      </div>
    </div>
  </div>
      </div>
    </div>
  </div>
  <script>
  function addRow() {
    const tableBody = document.querySelector('#ordonnanceTable tbody');
    const newRow = document.createElement('tr');

    newRow.innerHTML = `
      <td><input type="text" class="form-control" name="medicament[]" placeholder="Nom du médicament"></td>
      <td><input type="text" class="form-control" name="posologie[]" placeholder="Ex : 1 comprimé matin et soir"></td>
      <td><input type="text" class="form-control" name="duree[]" placeholder="Ex : 7 jours"></td>
      <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">🗑️</button>
      </td>
    `;
    tableBody.appendChild(newRow);
  }

  function removeRow(button) {
    button.closest('tr').remove();
  }
</script>

</body>
</html>
