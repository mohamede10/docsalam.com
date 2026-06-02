<?php
require_once "config/db.php";

if(isset($_POST['pays'])){
    $pays = $_POST['pays'];

    $stmt = $pdo->prepare("SELECT ville FROM villes WHERE pays = ? ORDER BY ville");
    $stmt->execute([$pays]);
    $villes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<option value="">Sélectionner la ville</option>';
    foreach($villes as $v){
        echo '<option value="'.htmlspecialchars($v['ville']).'">'.htmlspecialchars($v['ville']).'</option>';
    }
}
