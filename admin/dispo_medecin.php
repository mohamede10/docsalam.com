<?php
require_once "../config/db.php"; // Connexion PDO

try {
    // Requête avec jointure pour récupérer la disponibilité
    $stmt = $pdo->prepare("
        SELECT d.id, d.nom, d.prenom, d.specialite, d.email, d.telephone, d.pays, d.ville,
               GROUP_CONCAT(CONCAT(dm.jour, ' ', dm.heure_debut, '-', dm.heure_fin) SEPARATOR '<br>') AS disponibilites
        FROM doctors d
        LEFT JOIN disponibilites_medecin dm ON d.id = dm.medecin_id
        WHERE d.statut = 'valide'
        GROUP BY d.id
        ORDER BY d.nom
    ");
    $stmt->execute();
    $medecins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur base de données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Médecins</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

<div id='calendar'></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var medecinId = <?= $medecins[0]['id'] ?? 1 ?>; // Exemple : premier médecin sélectionné

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'fr',
        allDaySlot: false,
        slotMinTime: "08:00:00",
        slotMaxTime: "18:00:00",
        events: 'get_disponibilites.php?medecin_id=' + medecinId,
        eventClick: function(info) {
            let heure = info.event.startStr;
            if(confirm(`Prendre rendez-vous à ${heure} ?`)) {
                window.location.href = `prendre_rdv.php?medecin_id=${medecinId}&date=${heure}`;
            }
        }
    });

    calendar.render();
});
</script>

</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Liste des Médecins</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nom & Prénom</th>
                <th>Spécialité</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Pays</th>
                <th>Ville</th>
                <th>Disponibilités</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($medecins as $index => $medecin): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']) ?></td>
                <td><?= htmlspecialchars($medecin['specialite']) ?></td>
                <td><?= htmlspecialchars($medecin['email']) ?></td>
                <td><?= htmlspecialchars($medecin['telephone']) ?></td>
                <td><?= htmlspecialchars($medecin['pays']) ?></td>
                <td><?= htmlspecialchars($medecin['ville']) ?></td>
                <td><?= $medecin['disponibilites'] ?? 'Non définies' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
