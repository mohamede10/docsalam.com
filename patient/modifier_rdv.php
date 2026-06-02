<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit;
}

$patientId = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: rendezvous_avenir.php");
    exit;
}

$rdvId = $_GET['id'];

// Vérifie que le RDV appartient à ce patient
$stmt = $pdo->prepare("SELECT * FROM rendezvous WHERE id = ? AND patient_id = ?");
$stmt->execute([$rdvId, $patientId]);
$rdv = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rdv) {
    exit("Accès refusé.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date = $_POST["date_rdv"];
    $heure = $_POST["heure_rdv"];

    // Vérifier nouvelle date future
    if (strtotime($date) < strtotime(date('Y-m-d'))) {
        $message = "❌ La date doit être dans le futur.";
    } else {
        $update = $pdo->prepare("
            UPDATE rendezvous 
            SET date_rdv = ?, heure_rdv = ?, statut = 'en_attente'
            WHERE id = ?
        ");

        if ($update->execute([$date, $heure, $rdvId])) {
            header("Location: rendezvous_avenir.php?success=1");
            exit;
        } else {
            $message = "Erreur lors de la modification du rendez-vous.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier rendez-vous</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container p-4 mt-5 bg-white shadow rounded" style="max-width: 450px;">
    <h4 class="text-center text-success"><i class="fas fa-edit"></i> Modifier le rendez-vous</h4>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif ?>

    <form method="POST">
        <label class="form-label">Nouvelle date :</label>
        <input type="date" name="date_rdv" class="form-control mb-3" value="<?= $rdv['date_rdv'] ?>" required>

        <label class="form-label">Nouvelle heure :</label>
        <input type="time" name="heure_rdv" class="form-control mb-3" value="<?= substr($rdv['heure_rdv'], 0, 5) ?>" required>

        <button type="submit" class="btn btn-success w-100">Enregistrer</button>
        <a href="rendezvous_avenir.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
    </form>
</div>

</body>
</html>
