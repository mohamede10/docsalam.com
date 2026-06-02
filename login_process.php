<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "config/db.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {
        // Chercher l'utilisateur dans users
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];

                switch($user['role']) {
                    case 'admin':
                        header("Location: admin/dashboard_admin.php");
                        exit;
                    case 'patient':
                        header("Location: patient/dashboard_patient.php");
                        exit;
                    case 'medecin':
                        // Récupérer statut médecin
                        $stmt2 = $pdo->prepare("SELECT statut FROM doctors_info WHERE user_id = ?");
                        $stmt2->execute([$user['id']]);
                        $doctorInfo = $stmt2->fetch(PDO::FETCH_ASSOC);

                        if ($doctorInfo['statut'] === 'en_attente') {
                            $error = "Votre inscription est en attente de validation par l'administrateur, vous allez recevoir un mail ou un SMS de validation de votre inscription.";
                        } elseif ($doctorInfo['statut'] === 'rejete') {
                            $error = "Votre inscription a été rejetée par l'administrateur.";
                        } else {
                            header("Location: medecin/dashboard_medecin.php");
                            exit;
                        }
                        break;
                }
            } else {
                $error = "Mot de passe incorrect.";
            }
        } else {
            $error = "Email inconnu.";
        }
    } catch (PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Login - Message</title>
<style>
.modal {
    display: none; 
    position: fixed; 
    z-index: 9999; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    background-color: rgba(0,0,0,0.5);
    font-family: sans-serif;
}

.modal-content {
    background-color: #fff3cd;
    color: #856404;
    margin: 15% auto; 
    padding: 25px;
    border: 1px solid #ffeeba;
    width: 90%;
    max-width: 400px;
    border-radius: 10px;
    position: relative;
    text-align: center;
    font-size: 16px;
}

.close-btn {
    color: #0c671fff;
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
    background: none;
    border: none;
}

.close-btn:hover {
    color: #000;
}

.btn-ok {
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #0b750bff;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    color: #ffffffff;
}

.btn-ok:hover {
    background-color: #e0a800;
}
</style>
</head>
<body>

<?php if(!empty($error)): ?>
<div id="infoModal" class="modal">
    <div class="modal-content">
        <p>⚠️ <?php echo $error; ?></p>
        <button class="btn-ok" onclick="window.location.href='index.php'">D'accord</button>
    </div>
</div>

<script>
    // Afficher automatiquement la modale
    document.getElementById('infoModal').style.display = 'block';
</script>
<?php endif; ?>

</body>
</html>
