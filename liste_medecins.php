<?php
require_once '../config/db.php'; // connexion à ta base de données

// Requête pour récupérer les médecins avec leur spécialité et disponibilité
$sql = "SELECT m.id, u.nom, u.prenom, u.telephone, m.specialite, m.adresse, 
               d.jour, d.heure_debut, d.heure_fin
        FROM medecins m
        INNER JOIN users u ON u.id = m.user_id
        LEFT JOIN disponibilites_medecin d ON d.medecin_id = m.id
        ORDER BY u.nom ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$medecins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Liste des Médecins</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center text-success mb-5"><i class="fa fa-user-md"></i> Nos Médecins</h2>

    <div class="row g-4">
        <?php if ($medecins): ?>
            <?php foreach ($medecins as $medecin): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <?= htmlspecialchars($medecin['prenom'] . " " . $medecin['nom']) ?>
                            </h5>
                            <p class="card-text"><strong>Spécialité :</strong> <?= htmlspecialchars($medecin['specialite']) ?></p>
                            <p class="card-text"><strong>Adresse :</strong> <?= htmlspecialchars($medecin['adresse']) ?></p>
                            <p class="card-text"><strong>Téléphone :</strong> <?= htmlspecialchars($medecin['telephone']) ?></p>
                            
                            <?php if ($medecin['jour']): ?>
                                <p class="card-text text-success">
                                    <i class="fa fa-clock"></i> 
                                    Disponible : <?= htmlspecialchars($medecin['jour']) ?> 
                                    de <?= substr($medecin['heure_debut'],0,5) ?> à <?= substr($medecin['heure_fin'],0,5) ?>
                                </p>
                            <?php else: ?>
                                <p class="card-text text-danger"><i class="fa fa-clock"></i> Disponibilité non définie</p>
                            <?php endif; ?>

                            <a href="rdv.php?medecin_id=<?= $medecin['id'] ?>" class="btn btn-success w-100">
                                <i class="fa fa-calendar"></i> Prendre Rendez-vous
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">Aucun médecin disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
