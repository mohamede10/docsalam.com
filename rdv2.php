<?php
session_start();
require_once "config/db.php";

// --- Rendez-vous existants pour FullCalendar
$appointments = $pdo->query("
    SELECT r.id, r.date_rdv, r.heure_rdv, u.first_name, u.last_name, d.specialite
    FROM rendezvous r
    JOIN doctors_info d ON r.medecin_id = d.user_id
    JOIN users u ON u.id = d.user_id
    WHERE d.statut='valide'
")->fetchAll(PDO::FETCH_ASSOC);

$events = [];
foreach ($appointments as $rdv) {
    $events[] = [
        'title' => htmlspecialchars($rdv['first_name'].' '.$rdv['last_name'].' ('.$rdv['specialite'].')'),
        'start' => $rdv['date_rdv'].'T'.$rdv['heure_rdv'],
        'allDay' => false
    ];
}
$events_json = json_encode($events);

// --- Médecins par spécialité
$medecins_data = $pdo->query("
    SELECT u.id, u.first_name, u.last_name, d.specialite, u.country AS pays, u.city AS ville
    FROM users u
    JOIN doctors_info d ON u.id = d.user_id
    WHERE d.statut='valide'
")->fetchAll(PDO::FETCH_ASSOC);

$medecins_by_spec = [];
foreach ($medecins_data as $med) {
    $spec = $med['specialite'] ?? 'Autre';
    $medecins_by_spec[$spec][] = [
        'id' => $med['id'],
        'nom' => $med['first_name'].' '.$med['last_name'],
        'pays' => $med['pays'] ?? '-',
        'ville' => $med['ville'] ?? '-'
    ];
}

// --- Liste des pays
$countries = $pdo->query("SELECT DISTINCT pays FROM villes ORDER BY pays ASC")->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Prendre Rendez-vous - DocSalam</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<style>
body { padding-top:50px; background-color:#f8f9fa; }
#calendar { max-width:100%; height:600px; margin:0 auto; }
</style>
</head>
<body>

<div class="container">
  <h2 class="text-center mb-4">Choisissez un créneau pour votre rendez-vous</h2>
  <div id="calendar"></div>
</div>

<!-- Modal Prise de rendez-vous -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Prendre rendez-vous</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="progress mb-4">
          <div id="progressBar" class="progress-bar" role="progressbar" style="width:33%">Étape 1/3</div>
        </div>

        <form id="appointmentForm">
          <!-- Étape 1 : choix créneau -->
          <div id="step1">
            <div class="mb-3">
              <label>Date</label>
              <input type="date" class="form-control" id="modalDate" required>
            </div>
            <div class="mb-3">
              <label>Heure</label>
              <select class="form-control" id="timeSlotSelect" required></select>
            </div>
            <div class="mb-3">
              <label>Spécialité</label>
              <select class="form-control" id="specialiteSelect" required>
                <option value="">-- Sélectionner --</option>
              </select>
            </div>
            <div class="mb-3">
              <label>Médecin</label>
              <select class="form-control" id="medecinSelect" required>
                <option value="">-- Sélectionner --</option>
              </select>
            </div>
            <button type="button" class="btn btn-primary w-100" id="btnContinue">Continuer</button>
          </div>

          <!-- Étape 2 : choix login / register -->
          <div id="step2" style="display:none;">
            <h6>Vous avez déjà un compte ?</h6>
            <div class="mb-3">
              <button type="button" class="btn btn-outline-primary w-100 mb-2" id="btnShowLogin">Je me connecte</button>
              <button type="button" class="btn btn-outline-success w-100" id="btnShowRegister">Je ne suis pas inscrit</button>
            </div>

            <!-- Formulaires cachés par défaut -->
            <div id="loginForm" style="display:none; margin-top:15px;">
              <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" id="loginEmail">
              </div>
              <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" class="form-control" id="loginPassword">
              </div>
              <button type="button" class="btn btn-success w-100" id="btnLogin">Se connecter</button>
            </div>

            <div id="registerForm" style="display:none; margin-top:15px;">
              <div class="mb-3">
                <label>Nom complet</label>
                <input type="text" class="form-control" id="registerName">
              </div>
               <div class="mb-3">
                <label>Genre</label>
                <select class="form-control" id="registerGender">
                  <option value="">-- Sélectionner --</option>
                  <option value="male">Homme</option>
                  <option value="female">Femme</option>
                </select>
              </div>
              <div class="mb-3">
                <label>Téléphone</label>
                <input type="tel" class="form-control" id="registerPhone" required>
              </div>
              <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" id="registerEmail">
              </div>
              <div class="mb-3">
                <label>Pays</label>
                <select class="form-control" id="registerCountry">
                  <option value="">-- Sélectionner --</option>
                  <?php foreach($countries as $country): ?>
                    <option value="<?= htmlspecialchars($country) ?>"><?= htmlspecialchars($country) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label>Ville</label>
                <select class="form-control" id="registerCity">
                  <option value="">-- Sélectionner --</option>
                </select>
              </div>
               <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" class="form-control" id="registerPassword">
              </div>
              <button type="button" class="btn btn-primary w-100" id="btnRegister">Créer un compte</button>
            </div>
          </div>

          <!-- Étape 3 : validation rendez-vous -->
          <div id="step3" style="display:none;">
            <p class="text-success">Vous êtes connecté, vous pouvez maintenant valider votre rendez-vous.</p>
            <button type="submit" class="btn btn-success w-100">Valider le rendez-vous</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
const events = <?= $events_json ?>;
const medecins_by_spec = <?= json_encode($medecins_by_spec) ?>;
let isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
let pendingAppointment = null;
let currentUser = <?= isset($_SESSION['user_id']) ? json_encode([
    'id'=>$_SESSION['user_id'],
    'first_name'=>$_SESSION['first_name'],
    'last_name'=>$_SESSION['last_name']
]) : 'null' ?>;

document.addEventListener('DOMContentLoaded', function(){

  const calendarEl = document.getElementById('calendar');
  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    selectable: true,
    events: events,
    dateClick: function(info){
      document.getElementById('modalDate').value = info.dateStr;
      fillTimeSlots(info.dateStr);
      fillSpecialites();
      new bootstrap.Modal(document.getElementById('appointmentModal')).show();
    }
  });
  calendar.render();

  function fillTimeSlots(date){
    const select = document.getElementById('timeSlotSelect');
    select.innerHTML = '';
    for(let h=9; h<17; h++){
      ['00','30'].forEach(min=>{
        const t = h.toString().padStart(2,'0')+':'+min;
        const opt = document.createElement('option');
        opt.value = t; opt.textContent = t;
        if(events.some(e=>e.start === date+'T'+t)) opt.disabled = true;
        select.appendChild(opt);
      });
    }
  }

  function fillSpecialites(){
    const select = document.getElementById('specialiteSelect');
    select.innerHTML = '<option value="">-- Sélectionner --</option>';
    Object.keys(medecins_by_spec).forEach(spec=>{
      const opt = document.createElement('option');
      opt.value = spec; opt.textContent = spec;
      select.appendChild(opt);
    });
  }

  document.getElementById('specialiteSelect').addEventListener('change', function(){
    const medSelect = document.getElementById('medecinSelect');
    medSelect.innerHTML = '<option value="">-- Sélectionner --</option>';
    const spec = this.value;
    if(medecins_by_spec[spec]){
      medecins_by_spec[spec].forEach(d=>{
        const opt = document.createElement('option');
        opt.value = d.id;
        opt.textContent = d.nom+' ('+d.ville+', '+d.pays+')';
        medSelect.appendChild(opt);
      });
    }
  });

  // --- Étape 1 → Continuer
  document.getElementById('btnContinue').addEventListener('click', function(){
    pendingAppointment = {
      date_rdv: document.getElementById('modalDate').value,
      heure_rdv: document.getElementById('timeSlotSelect').value,
      specialite: document.getElementById('specialiteSelect').value,
      medecin_id: document.getElementById('medecinSelect').value
    };
    if(!pendingAppointment.date_rdv || !pendingAppointment.heure_rdv || !pendingAppointment.specialite || !pendingAppointment.medecin_id){
      return alert('Veuillez remplir tous les champs');
    }
    document.getElementById('step1').style.display='none';
    document.getElementById('step2').style.display='block';
    updateProgress(2);
  });

  // --- Boutons choix login / register
  document.getElementById('btnShowLogin').addEventListener('click', function(){
    document.getElementById('loginForm').style.display='block';
    document.getElementById('registerForm').style.display='none';
    updateProgress(2);
  });
  document.getElementById('btnShowRegister').addEventListener('click', function(){
    document.getElementById('loginForm').style.display='none';
    document.getElementById('registerForm').style.display='block';
    updateProgress(2);
  });

  // --- Login AJAX
  document.getElementById('btnLogin').addEventListener('click', function(){
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value.trim();
    if(!email || !password) return alert('Veuillez remplir tous les champs');
    fetch('ajax_login.php',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({email,password})
    }).then(r=>r.json()).then(res=>{
      if(res.success){ 
        isLoggedIn = true;
        currentUser = res.user;
        showStep3();
      } else alert(res.message);
    });
  });

  // --- Register AJAX
  document.getElementById('btnRegister').addEventListener('click', function(){
  const name = document.getElementById('registerName').value.trim();
  const email = document.getElementById('registerEmail').value.trim();
  const password = document.getElementById('registerPassword').value.trim();
  const phone = document.getElementById('registerPhone').value.trim(); // ✅ ajouté
  const country = document.getElementById('registerCountry').value;
  const city = document.getElementById('registerCity').value;
  const gender = document.getElementById('registerGender').value;

  if(!name || !email || !password || !phone || !country || !city || !gender)
      return alert('Veuillez remplir tous les champs');

  fetch('ajax_register.php',{
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({name,email,password,phone,country,city,gender}) // ✅ phone ajouté
  }).then(r=>r.json()).then(res=>{
    if(res.success){ 
      isLoggedIn = true;
      currentUser = { first_name: name.split(' ')[0], last_name: name.split(' ')[1] || '-' };
      showStep3();
    } else alert(res.message);
  });
  });

  // --- Charger villes dynamiquement
  document.getElementById('registerCountry').addEventListener('change', function(){
    const country = this.value;
    const citySelect = document.getElementById('registerCity');
    citySelect.innerHTML = '<option value="">-- Sélectionner --</option>';
    if(!country) return;
    fetch('ajax_get_cities.php?country=' + encodeURIComponent(country))
        .then(res => res.json())
        .then(cities => {
            cities.forEach(city => {
                const opt = document.createElement('option');
                opt.value = city;
                opt.textContent = city;
                citySelect.appendChild(opt);
            });
        });
  });

  // --- Étape 3 : infos patient
  function showStep3(){
    document.getElementById('step1').style.display='none';
    document.getElementById('step2').style.display='none';
    const step3 = document.getElementById('step3');
    step3.style.display='block';
    updateProgress(3);
    step3.querySelector('p.text-success').textContent = `Bonjour ${currentUser.first_name} ${currentUser.last_name}, vous pouvez maintenant valider votre rendez-vous.`;
  }

  // --- Progress bar
  function updateProgress(step){
    const bar = document.getElementById('progressBar');
    if(step===1){ bar.style.width='33%'; bar.textContent='Étape 1/3'; }
    else if(step===2){ bar.style.width='66%'; bar.textContent='Étape 2/3'; }
    else if(step===3){ bar.style.width='100%'; bar.textContent='Étape 3/3'; }
  }

  // --- Validation rendez-vous
  document.getElementById('appointmentForm').addEventListener('submit', function(e){
    e.preventDefault();
    if(!isLoggedIn) return alert('Veuillez vous connecter ou créer un compte');
    const fd = new FormData();
    Object.keys(pendingAppointment).forEach(k=>fd.append(k, pendingAppointment[k]));
    fetch('submit_appointment.php',{method:'POST', body:fd})
      .then(r=>r.json())
      .then(res=>{
        if(res.success) { alert('✅ Rendez-vous réservé !'); location.reload(); }
        else alert(res.message);
      });
  });

});
</script>
</body>
</html>
