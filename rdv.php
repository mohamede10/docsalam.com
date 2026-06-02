<?php
session_start();
require_once "config/db.php"; // connexion PDO

// Récupérer les rendez-vous avec infos médecin + patient
$sql = "
    SELECT r.id, r.date_rdv, r.heure_rdv, r.statut,
           m.first_name AS medecin_nom, m.last_name AS medecin_prenom, d.specialite,
           p.first_name AS patient_nom, p.last_name AS patient_prenom
    FROM rendezvous r
    JOIN users m ON r.medecin_id = m.id
    JOIN doctors_info d ON m.id = d.user_id
    JOIN users p ON r.patient_id = p.id
    WHERE d.statut='valide'
";
$appointments = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Construire les événements pour FullCalendar
$events = [];
foreach ($appointments as $rdv) {
    $events[] = [
        'id'    => $rdv['id'],
        'title' => $rdv['patient_nom']." ".$rdv['patient_prenom']." avec Dr ".$rdv['medecin_nom']." (".$rdv['specialite'].")",
        'start' => $rdv['date_rdv']."T".substr($rdv['heure_rdv'], 0, 5),
        'color' => match($rdv['statut']) {
            'confirme' => '#28a745',
            'annule'   => '#dc3545',
            'termine'  => '#6c757d',
            default    => '#0d6efd'
        }
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Calendrier des Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
  <style>
    body { font-family: Arial, sans-serif; background:#f8f9fa; margin:0; padding:0; }
    .container { display: flex; gap:20px; padding:20px; }
    .left { flex: 1; background:#ffffff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
    .right { flex: 2; background:#ffffff; padding:15px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
    #calendar { max-width: 100%; }

    /* bloc étapes */
    .steps { display:flex; flex-direction:column; gap:15px; margin-top:20px; }
    .step {
      border-radius: 50px 0 50px 50px;
      color:#fff; padding:20px; font-weight:bold;
      display:flex; align-items:center; gap:15px;
      box-shadow:0 4px 8px rgba(0,0,0,0.15);
    }
    .step img { width:40px; height:40px; }
    .step.orange { background:#ff7043; }
    .step.green { background:#43a047; }
    .step.pink { background:#d81b60; }

    /* couleur de fond et texte pour la date du jour */
    .fc-day-today {
      background-color: #0d6efd !important; 
      color: #fff !important;
      border-radius: 6px;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Colonne gauche -->
    <div class="left">
      <h2>Bienvenue sur <span style="color:#28a745;">DocSalam</span></h2>
      <p>
        Avec DocSalam, prenez rendez-vous facilement avec nos médecins qualifiés 
        dans plusieurs spécialités (Cardiologie, Pédiatrie, Neurologie, etc.).<br><br>
        ✔️ Gagnez du temps<br>
        ✔️ Accédez à des médecins validés<br>
        ✔️ Suivi de vos consultations en ligne
      </p>

      <!-- bloc étapes -->
      <div class="steps">
        <a href=""></a>
        <div class="step orange">
          <img src="https://cdn-icons-png.flaticon.com/512/3774/3774299.png" alt="Médecin" width="60">

          1. Médecin disponible
        </div>
        <div class="step green">
          <img src="https://cdn-icons-png.flaticon.com/512/854/854878.png" alt="Carte">
          2. Trouvez un lieu de soins
        </div>
        <div class="step pink">
          <img src="https://cdn-icons-png.flaticon.com/512/159/159832.png" alt="Appel">
          3. Appelez DocSalam<br>+224 613 147 070
        </div>
      </div>
    </div>

    <!-- Colonne droite -->
    <div class="right">
      <h2 style="text-align:center;">Calendrier des Rendez-vous</h2>
      <div id="calendar"></div>
    </div>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      locale: 'fr',
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
      },
      events: <?= json_encode($events) ?>,
      eventClick: function(info) {
      const event = info.event;

      Swal.fire({
        title: 'A déjà un rendez-vous',
        html: `
          <div style="text-align:left;">
            <p><strong>Médecin :</strong> ${event.title.split(" avec ")[1]}</p>
            <p><strong>Date :</strong> ${event.start.toLocaleDateString('fr-FR')}</p>
            <p><strong>Heure :</strong> ${event.start.toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'})}</p>
          </div>
        `,
        imageUrl: 'https://cdn-icons-png.flaticon.com/512/747/747310.png', // Icône calendrier
        imageWidth: 80,
        imageHeight: 80,
        imageAlt: 'Calendrier',
        confirmButtonText: 'Fermer',
        confirmButtonColor: '#3085d6',
        showCloseButton: true,
        backdrop: true
      });
    }

    });
    calendar.render();
  });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
