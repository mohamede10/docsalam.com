<?php
session_start();
include 'config/db.php'; // connexion PDO

// Récupération des filtres envoyés par GET
$specialite = $_GET['specialite'] ?? '';
$pays       = $_GET['pays'] ?? '';
$ville      = $_GET['ville'] ?? '';

// Construire la requête SQL dynamique
$sql = "
    SELECT u.id, u.first_name, u.last_name, u.email, u.phone,
           u.country AS pays, u.city AS ville,
           d.specialite, d.hopital, d.statut
    FROM users u
    JOIN doctors_info d ON u.id = d.user_id
    WHERE u.role='medecin' AND d.statut='valide'
";

$params = [];
if (!empty($specialite)) {
    $sql .= " AND d.specialite = :specialite";
    $params['specialite'] = $specialite;
}
if (!empty($pays)) {
    $sql .= " AND u.country = :pays";
    $params['pays'] = $pays;
}
if (!empty($ville)) {
    $sql .= " AND u.city = :ville";
    $params['ville'] = $ville;
}

$sql .= " ORDER BY d.specialite, u.first_name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Filtres dynamiques (pour affichage des listes déroulantes)
$allDocs = $pdo->query("
    SELECT d.specialite, u.country AS pays, u.city AS ville
    FROM users u
    JOIN doctors_info d ON u.id = d.user_id
    WHERE u.role='medecin' AND d.statut='valide'
")->fetchAll(PDO::FETCH_ASSOC);

$specialites = array_unique(array_map(fn($m)=>$m['specialite'], $allDocs));
$pays_list   = array_unique(array_map(fn($m)=>$m['pays'], $allDocs));
sort($specialites); sort($pays_list);

// Villes par pays
$villes_by_pays = [];
foreach($allDocs as $m){
    $villes_by_pays[$m['pays']][] = $m['ville'];
}
foreach($villes_by_pays as $p => $villes){
    $villes_by_pays[$p] = array_values(array_unique($villes));
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultats de recherche</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .doctor-card { transition: transform 0.2s, box-shadow 0.2s; }
    .doctor-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    .card-title { font-size: 1.2rem; font-weight: 600; }
    .card-text i { color: #0d6efd; }
    .profile-img { width: 100%; max-width: 100px; height: 100px; object-fit: cover; border-radius: 5px; }
  </style>
</head>
<body>
<div class="container py-4">
  <h1 class="mb-4 text-center"> 
    <strong class="text-success">Doc</strong><strong class="text-primary">Salam</strong>
    <br><small class="text-muted">nos médecins disponibles</small>
  </h1>

  <!-- Filtres -->
  <div class="row mb-4 g-3">
    <div class="col-12 col-md-3">
      <select id="filterSpecialite" class="form-select">
        <option value="">Toutes les spécialités</option>
        <?php foreach($specialites as $spec): ?>
          <option value="<?= htmlspecialchars($spec) ?>"><?= htmlspecialchars($spec) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-3">
      <select id="filterPays" class="form-select">
        <option value="">Tous les pays</option>
        <?php foreach($pays_list as $p): ?>
          <option value="<?= htmlspecialchars($p) ?>"><?= htmlspecialchars($p) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-3">
      <select id="filterVille" class="form-select">
        <option value="">Toutes les villes</option>
      </select>
    </div>
    <div class="col-12 col-md-3">
      <a href="rdv.php" class="btn btn-success w-100">Voir le calendrier</a>
    </div>
  </div>

  <!-- Liste Médecins -->
  <div class="row g-4" id="medecinsList">
  <?php if ($doctors): ?>
    <?php foreach ($doctors as $doc): ?>
      <div class="col-12 col-md-6 doctor-item" 
           data-spec="<?= htmlspecialchars($doc['specialite']) ?>" 
           data-pays="<?= htmlspecialchars($doc['pays']) ?>" 
           data-ville="<?= htmlspecialchars($doc['ville']) ?>">
        <div class="card doctor-card shadow-sm p-3 h-100">
          <div class="row g-3 align-items-center">
            <div class="col-8">
              <h5 class="card-title">Dr. <?= htmlspecialchars($doc['first_name'].' '.$doc['last_name']) ?></h5>
              <p class="card-text mb-2">
                <i class="fas fa-stethoscope me-1"></i><strong>Spécialité:</strong> <?= htmlspecialchars($doc['specialite']) ?><br>
                <i class="fas fa-hospital me-1"></i><strong>Hôpital:</strong> <?= htmlspecialchars($doc['hopital']) ?><br>
                <i class="fas fa-globe-americas me-1"></i><strong>Pays:</strong> <?= htmlspecialchars($doc['pays']) ?><br>
                <i class="fas fa-city me-1"></i><strong>Ville:</strong> <?= htmlspecialchars($doc['ville']) ?><br>
                <i class="fas fa-envelope me-1"></i><strong>Email:</strong> <?= htmlspecialchars($doc['email']) ?><br>
                <i class="fas fa-phone me-1"></i><strong>Téléphone:</strong> <?= htmlspecialchars($doc['phone'] ?? 'N/A') ?>
              </p>
              <a href="#" class="btn btn-primary w-100 btn-rdv"
                 data-id="<?= $doc['id'] ?>"
                 data-nom="Dr. <?= htmlspecialchars($doc['first_name'].' '.$doc['last_name']) ?>"
                 data-spec="<?= htmlspecialchars($doc['specialite']) ?>"
                 data-hopital="<?= htmlspecialchars($doc['hopital']) ?>">
                 <i class="far fa-calendar-check me-1"></i>Prendre rendez-vous
              </a>
            </div>
            <div class="col-4 text-center">
              <img src="https://img.freepik.com/vecteurs-premium/profil-du-medecin-icone-du-service-medical_617655-48.jpg"
                   alt="Photo du médecin" class="profile-img img-fluid">
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="col-12 text-center"><p>Aucun médecin trouvé.</p></div>
  <?php endif; ?>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const villesByPays = <?= json_encode($villes_by_pays) ?>;

  const filterSpec = document.getElementById('filterSpecialite');
  const filterPays = document.getElementById('filterPays');
  const filterVille = document.getElementById('filterVille');
  const doctors = document.querySelectorAll('.doctor-item');

  // Mettre à jour la liste des villes selon le pays choisi
  filterPays.addEventListener('change', function(){
    const pays = this.value;
    filterVille.innerHTML = '<option value="">Toutes les villes</option>';
    if(pays && villesByPays[pays]){
      villesByPays[pays].forEach(v=>{
        const opt=document.createElement('option');
        opt.value=v; opt.textContent=v;
        filterVille.appendChild(opt);
      });
    }
    applyFilters();
  });

  [filterSpec, filterVille].forEach(el=>el.addEventListener('change', applyFilters));

  function applyFilters(){
    const spec = filterSpec.value.toLowerCase();
    const pays = filterPays.value.toLowerCase();
    const ville = filterVille.value.toLowerCase();

    doctors.forEach(card=>{
      const match = 
        (!spec || card.dataset.spec.toLowerCase()===spec) &&
        (!pays || card.dataset.pays.toLowerCase()===pays) &&
        (!ville || card.dataset.ville.toLowerCase()===ville);
      card.style.display = match ? 'block':'none';
    });
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
