<?php
session_start();
require_once "../config/db.php";

// Vérifier si l'ID du médecin est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Médecin non spécifié.";
    exit;
}

$doctor_id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        echo "Médecin introuvable.";
        exit;
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du Médecin - <?= htmlspecialchars($doctor['prenom'] . ' ' . $doctor['nom']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Détails du Médecin</h2>
    <a href="medecins.php" class="btn btn-secondary mb-3">← Retour à la liste</a>
    <table class="table table-bordered">
        <tr>
            <th>Nom complet</th>
            <td><?= htmlspecialchars($doctor['prenom'] . ' ' . $doctor['nom']) ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($doctor['email']) ?></td>
        </tr>
        <tr>
            <th>Téléphone</th>
            <td><?= htmlspecialchars($doctor['telephone']) ?></td>
        </tr>
        <tr>
            <th>Genre</th>
            <td><?= htmlspecialchars($doctor['genre'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Pays</th>
            <td><?= htmlspecialchars($doctor['pays']) ?></td>
        </tr>
        <tr>
            <th>Ville</th>
            <td><?= htmlspecialchars($doctor['ville']) ?></td>
        </tr>
        <tr>
            <th>Spécialité</th>
            <td><?= htmlspecialchars($doctor['specialite']) ?></td>
        </tr>
        <tr>
            <th>Hôpital</th>
            <td><?= htmlspecialchars($doctor['hopital']) ?></td>
        </tr>
        <tr>
            <th>Licence médicale</th>
            <td><?= htmlspecialchars($doctor['licence_medicale']) ?></td>
        </tr>
        <tr>
            <th>Statut</th>
            <td>
                <?php
                if ($doctor['statut'] === 'en_attente') echo '<span class="badge bg-warning">En attente</span>';
                elseif ($doctor['statut'] === 'valide') echo '<span class="badge bg-success">Validé</span>';
                elseif ($doctor['statut'] === 'rejete') echo '<span class="badge bg-danger">Rejeté</span>';
                ?>
            </td>
        </tr>
        <tr>
            <th>Date d'inscription</th>
            <td><?= htmlspecialchars($doctor['created_at']) ?></td>
        </tr>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
