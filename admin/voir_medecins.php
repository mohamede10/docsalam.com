<?php 
session_start();
require '../config/db.php';

// Récupération des filtres envoyés depuis le formulaire
$specialite = $_GET['specialite'] ?? '';
$pays       = $_GET['pays'] ?? '';
$ville      = $_GET['ville'] ?? '';
$symptome   = $_GET['symptome'] ?? '';

// Requête de base : tous les médecins
$sql = "
    SELECT u.id, u.first_name, u.last_name, u.country AS pays, u.city AS ville,
           d.specialite, d.hopital
    FROM users u
    JOIN doctors_info d ON u.id = d.user_id
    WHERE u.role='medecin' AND d.statut='valide'
";

$params = [];

// Appliquer les filtres seulement si remplis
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
if (!empty($symptome)) {
    // Ici, il faut relier symptomes ↔ médecins (via une table pivot ou description).
    // Exemple simple : si tu as une table "symptome_medecin"
    $sql .= " AND EXISTS (
        SELECT 1 FROM symptome_medecin sm 
        WHERE sm.medecin_id = u.id AND sm.symptome = :symptome
    )";
    $params['symptome'] = $symptome;
}

$sql .= " ORDER BY d.specialite, u.first_name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$medecins = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer toutes les valeurs (pour remplir les listes déroulantes dynamiques)
$allDocs = $pdo->query("
    SELECT d.specialite, u.country AS pays, u.city AS ville
    FROM users u
    JOIN doctors_info d ON u.id = d.user_id
    WHERE u.role='medecin' AND d.statut='valide'
")->fetchAll(PDO::FETCH_ASSOC);

$specialites = array_unique(array_map(fn($m)=>$m['specialite'], $allDocs));
$pays_list   = array_unique(array_map(fn($m)=>$m['pays'], $allDocs));
sort($specialites); sort($pays_list);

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
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nos Médecins - Prendre Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .doctor-card { transition: transform 0.2s, box-shadow 0.2s; }
    .doctor-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    .card-title { font-size: 1.2rem; font-weight: 600; }
    .card-text i { color: #0d6efd; }
    .profile-img { width: 100%; max-width: 120px; height: 120px; object-fit: cover; border-radius: 5px; }
  </style>
</head>
<body>
<div class="container py-3">
  <h1 class="mb-4 text-center"> 
    <strong class="text-success">Doc</strong><strong class="text-primary">Salam</strong>
    <br><small class="text-muted">nos médecins de confiance</small>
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
     <a href="../rdv.php" class="btn btn-success w-100">Voir le calendrier</a>
    </div>
  </div>

  <!-- Liste Médecins -->
  <div class="row g-4" id="medecinsList">
  <?php if ($medecins): ?>
    <?php foreach ($medecins as $med): ?>
      <div class="col-12 col-md-6 doctor-item" 
           data-spec="<?= htmlspecialchars($med['specialite']) ?>" 
           data-pays="<?= htmlspecialchars($med['pays']) ?>" 
           data-ville="<?= htmlspecialchars($med['ville']) ?>">
        <div class="card doctor-card shadow-sm p-3 h-100">
          <div class="row g-3 align-items-center">
            <div class="col-8">
              <h5 class="card-title">Dr. <?= htmlspecialchars($med['first_name'].' '.$med['last_name']) ?></h5>
              <p class="card-text mb-2">
                <i class="fas fa-stethoscope me-1"></i><strong>Spécialité:</strong> <?= htmlspecialchars($med['specialite']) ?><br>
                <i class="fas fa-hospital me-1"></i><strong>Hôpital:</strong> <?= htmlspecialchars($med['hopital']) ?><br>
                <i class="fas fa-globe-americas me-1"></i><strong>Pays:</strong> <?= htmlspecialchars($med['pays']) ?><br>
                <i class="fas fa-city me-1"></i><strong>Ville:</strong> <?= htmlspecialchars($med['ville']) ?>
              </p>
              <!-- Bouton RDV -->
              <a href="#"
                 class="btn btn-primary w-100 w-md-auto btn-rdv"
                 data-id="<?= $med['id'] ?>"
                 data-nom="Dr. <?= htmlspecialchars($med['first_name'].' '.$med['last_name']) ?>"
                 data-spec="<?= htmlspecialchars($med['specialite']) ?>"
                 data-hopital="<?= htmlspecialchars($med['hopital']) ?>"
                 data-ville="<?= htmlspecialchars($med['ville']) ?>"
                 data-pays="<?= htmlspecialchars($med['pays']) ?>">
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
<!-- ✅ Modal Prendre rendez-vous -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Prendre rendez-vous</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="progress mb-4">
          <div id="progressBar" class="progress-bar" role="progressbar" style="width:25%">Étape 1/4</div>
        </div>

        <form id="appointmentForm">
          <!-- Étape 1 -->
          <div id="step1">
            <input type="hidden" id="medecinId">
            <div class="mb-3">
              <label class="form-label">Médecin</label>
              <input type="text" class="form-control" id="medecinName" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Spécialité</label>
              <input type="text" class="form-control" id="medecinSpec" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Date</label>
              <input type="date" class="form-control" id="modalDate" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Heure</label>
              <select class="form-select" id="timeSlotSelect" required></select>
            </div>
            <button type="button" class="btn btn-primary w-100" id="btnContinue">Continuer</button>
          </div>

          <!-- Étape 2 -->
          <div id="step2" style="display:none;">
            <h6 class="mb-3">Vous avez déjà un compte chez DocSalam ?</h6>
            <div class="mb-3">
              <button type="button" class="btn btn-outline-primary w-100 mb-2" id="btnShowLogin">Oui j'ai un compte</button>
              <button type="button" class="btn btn-outline-success w-100" id="btnShowRegister">Non je n'ai pas de compte</button>
            </div>

            <!-- Login -->
            <div id="loginForm" style="display:none; margin-top:15px;">
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="loginEmail">
              </div>
              <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="loginPassword">
              </div>
              <button type="button" class="btn btn-success w-100" id="btnLogin">Se connecter</button>
            </div>

            <!-- Register -->
            <div id="registerForm" style="display:none; margin-top:15px;">
              <div class="mb-3"><label class="form-label">Nom complet</label><input type="text" class="form-control" id="registerName"></div>
              <div class="mb-3"><label class="form-label">Genre</label>
                <select class="form-select" id="registerGender">
                  <option value="">-- Sélectionner --</option>
                  <option value="male">Homme</option>
                  <option value="female">Femme</option>
                </select>
              </div>
              <div class="mb-3"><label class="form-label">Téléphone</label><input type="tel" class="form-control" id="registerPhone"></div>
              <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" id="registerEmail"></div>
              <div class="mb-3"><label class="form-label">Pays</label><input type="text" class="form-control" id="registerCountry"></div>
              <div class="mb-3"><label class="form-label">Ville</label><input type="text" class="form-control" id="registerCity"></div>
              <div class="mb-3"><label class="form-label">Mot de passe</label><input type="password" class="form-control" id="registerPassword"></div>
              <button type="button" class="btn btn-primary w-100" id="btnRegister">Créer un compte</button>
            </div>
          </div>

          <!-- Étape 3 -->
          <div id="step3" style="display:none;">
            <h6 class="mb-3">Sélectionnez votre moyen de paiement</h6>
            <div class="mb-3">
              <select class="form-select" id="paymentMethod" required>
                <option value="">-- Choisir --</option>
                <option value="visa">Carte Visa</option>
                <option value="orange">Orange Money</option>
                <option value="mtn">MTN Mobile Money</option>
              </select>
            </div>
            <div id="paymentDetails"></div>
            <button type="button" class="btn btn-primary w-100 mt-3" id="btnPay">Procéder au paiement</button>
          </div>

          <!-- Étape 4 -->
          <div id="step4" style="display:none;">
            <p class="text-success">✅ Paiement validé. Vous pouvez maintenant confirmer votre rendez-vous.</p>
            <button type="submit" class="btn btn-success w-100">Confirmer le rendez-vous</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>

<script>
document.addEventListener('DOMContentLoaded', function(){
  let pendingAppointment = null;
  let isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
  let currentUser = <?= isset($_SESSION['user_id']) 
    ? json_encode(['id'=>$_SESSION['user_id'],'first_name'=>$_SESSION['first_name'],'last_name'=>$_SESSION['last_name']]) 
    : 'null' ?>;

  // === 1. Clic sur bouton "Prendre rendez-vous" ===
  document.querySelectorAll('.btn-rdv').forEach(btn=>{
    btn.addEventListener('click', function(){
      const id = this.dataset.id;
      const name = this.dataset.nom;
      const spec = this.dataset.spec;

      document.getElementById('medecinId').value = id;
      document.getElementById('medecinName').value = name;
      document.getElementById('medecinSpec').value = spec;

      resetSteps();
      new bootstrap.Modal(document.getElementById('appointmentModal')).show();
    });
  });

  // === 2. Étape 1 -> Étape 2 ===
  document.getElementById('btnContinue').addEventListener('click', function(){
    pendingAppointment = {
      medecin_id: document.getElementById('medecinId').value,
      date_rdv: document.getElementById('modalDate').value,
      heure_rdv: document.getElementById('timeSlotSelect').value
    };
    if(!pendingAppointment.medecin_id || !pendingAppointment.date_rdv || !pendingAppointment.heure_rdv){
      return alert("Veuillez remplir tous les champs !");
    }
    showStep(2);
  });

  // === 3. Étape 2 : login / register ===
  document.getElementById('btnShowLogin').onclick=()=>{loginForm.style.display='block';registerForm.style.display='none';};
  document.getElementById('btnShowRegister').onclick=()=>{loginForm.style.display='none';registerForm.style.display='block';};

  // Login AJAX
  document.getElementById('btnLogin').onclick=function(){
    fetch('../ajax_login.php',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify({email:loginEmail.value,password:loginPassword.value})
    }).then(r=>r.json()).then(res=>{
      if(res.success){isLoggedIn=true;currentUser=res.user;showStep(3);} else alert(res.message);
    });
  };

  // Register AJAX
  document.getElementById('btnRegister').onclick=function(){
    const name=registerName.value.trim();
    if(!name||!registerEmail.value||!registerPassword.value||!registerPhone.value||!registerCountry.value||!registerCity.value||!registerGender.value){
      return alert('Veuillez remplir tous les champs');
    }
    fetch('../ajax_register.php',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify({
        name,email:registerEmail.value,password:registerPassword.value,
        phone:registerPhone.value,country:registerCountry.value,
        city:registerCity.value,gender:registerGender.value
      })
    }).then(r=>r.json()).then(res=>{
      if(res.success){
        isLoggedIn=true;
        currentUser={first_name:name.split(' ')[0],last_name:name.split(' ')[1]||'-'};
        showStep(3);
      } else alert(res.message);
    });
  };

  // === 4. Paiement ===
  paymentMethod.addEventListener('change', function(){
    const details=document.getElementById('paymentDetails');
    details.innerHTML='';
    if(this.value==='visa'){
      details.innerHTML =
        '<div class="mb-3"><label>Numéro de carte</label><input class="form-control"></div>'+
        '<div class="mb-3"><label>Date expiration</label><input type="month" class="form-control"></div>'+
        '<div class="mb-3"><label>CVV</label><input type="text" class="form-control"></div>';
    } else if(this.value==='orange' || this.value==='mtn'){
      details.innerHTML =
        '<div class="mb-3"><label>Numéro de téléphone lié au compte</label><input type="tel" class="form-control"></div>';
    }
  });

  document.getElementById('btnPay').onclick=function(){
    if(!paymentMethod.value) return alert('Choisissez un moyen de paiement');
    alert('✅ Paiement validé avec '+paymentMethod.value);
    showStep(4);
  };

  // === 5. Soumission finale ===
  document.getElementById('appointmentForm').onsubmit=function(e){
    e.preventDefault();
    const fd=new FormData();
    Object.keys(pendingAppointment).forEach(k=>fd.append(k,pendingAppointment[k]));
   fetch('../submit_appointment.php', { method: 'POST', body: fd })
  .then(r => r.json())
  .then(res => {
    alert(res.message);
    if (res.redirect) {
      window.location.href = '../' + res.redirect; // redirection login ou dashboard
    } else if (res.success) {
      location.reload();
    }
  });

  };

  // === Helpers ===
  function resetSteps(){showStep(1);}
  function showStep(step){
    ['step1','step2','step3','step4'].forEach((id,i)=>{
      document.getElementById(id).style.display = (i===step-1)?'block':'none';
    });
    updateProgress(step);
  }
  function updateProgress(step){
    const bar=document.getElementById('progressBar');
    bar.style.width=(step*25)+'%';
    bar.textContent='Étape '+step+'/4';
  }

  // Générer les créneaux horaires
  document.getElementById('modalDate').addEventListener('change', function(){
    const date=this.value;
    const select = document.getElementById('timeSlotSelect');
    select.innerHTML='';
    for(let h=9; h<17; h++){
      ['00','30'].forEach(min=>{
        const t=h.toString().padStart(2,'0')+':'+min;
        const opt=document.createElement('option');
        opt.value=t; opt.textContent=t;
        select.appendChild(opt);
      });
    }
  });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</html>