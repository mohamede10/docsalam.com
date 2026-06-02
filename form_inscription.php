<?php 
require_once "config/db.php";

// Récupération des spécialités pour le médecin
$stmt = $pdo->query("SELECT id, nom FROM specialites ORDER BY nom ASC");
$specialties = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération des pays distincts depuis la table villes
$stmt = $pdo->query("SELECT DISTINCT pays FROM villes ORDER BY pays ASC");
$countries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération de toutes les villes
$stmt = $pdo->query("SELECT id, pays, ville FROM villes ORDER BY ville ASC");
$villes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>DocSalam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Styles et bibliothèques (Bootstrap, FontAwesome, etc.) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .container { max-width: 500px; padding: 20px; }
        .flip-card { perspective: 1000px; width: 100%; }
        .flip-card-inner { position: relative; width: 100%; transition: transform 0.8s; transform-style: preserve-3d; }
        .flip-card.flipped .flip-card-inner { transform: rotateY(180deg); }
        .flip-card-front, .flip-card-back { position: absolute; width: 100%; backface-visibility: hidden; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); background: #fff; }
        .flip-card-back { transform: rotateY(180deg); }
        .form-control { border-radius: 10px; }
        .btn-custom { border-radius: 10px; font-weight: 600; padding: 10px; }
        .icon-input { position: relative; }
        .icon-input i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #666; }
        .icon-input input, .icon-input select { padding-left: 40px; }
        .switch-buttons { display: flex; justify-content: center; margin-bottom: 20px; }
        .switch-buttons .btn { margin: 0 5px; }
        body::before { content: ""; position: fixed; top:0; left:0; width:100%; height:100%; background: url('img/O4YIN80.jpg') no-repeat center center; background-size: cover; filter: blur(0px); z-index: -1; }
        
        /* Checkbox personnalisée */
        .custom-check:checked {
            background-color: #1e76fb;
            border-color: #1e76fb;
        }
        .custom-check:checked[type=checkbox] {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='white' d='M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0l-3.5-3.5a1 1 0 0 1 1.4-1.4l2.8 2.8 6.8-6.8a1 1 0 0 1 1.4 0z'/%3e%3c/svg%3e");
        }
    </style>

    <script>
        function showForm(role){
            const flipCard = document.querySelector('.flip-card');
            if(role==='doctor'){flipCard.classList.add('flipped');} 
            else{flipCard.classList.remove('flipped');}
        }

        // Données dynamiques pays → villes depuis PHP
        const villes = <?php echo json_encode($villes, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;

        function updateCities(selectCountry, selectCity){
            const country = selectCountry.value;
            selectCity.innerHTML = "<option value=''>-- Sélectionnez une ville --</option>";
            villes.forEach(v=>{
                if(v.pays === country){
                    let opt = document.createElement("option");
                    opt.value = v.ville;
                    opt.textContent = v.ville;
                    selectCity.appendChild(opt);
                }
            });
        }
    </script>
</head>
<body>
<div class="container">
    <div class="switch-buttons">
        <button class="btn btn-outline-secondary btn-custom" onclick="showForm('patient')"><i class="fa fa-user"></i> Patient</button>
        <button class="btn btn-outline-primary btn-custom" onclick="showForm('doctor')"><i class="fa fa-user-md"></i> Médecin</button>
    </div>

    <div class="flip-card">
        <div class="flip-card-inner">
            <!-- Patient -->
            <div class="flip-card-front">
                <h3 class="text-secondary text-center mb-4"><i class="fa fa-user"></i> Inscription Patient</h3>
                <form action="register_patient.php" method="POST">
                    <div class="mb-3 icon-input"><i class="fa fa-user"></i><input type="text" class="form-control" name="name" placeholder="Nom complet" required></div>
                    <div class="mb-3 icon-input"><i class="fa fa-envelope"></i><input type="email" class="form-control" name="email" placeholder="Email" required></div>
                    <div class="mb-3 icon-input"><i class="fa fa-phone"></i>
                        <input type="tel" class="form-control" name="phone" placeholder="+22461314707" pattern="^\+[0-9]{8,15}$" required>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-venus-mars"></i>
                        <select class="form-control" name="gender" required>
                            <option value="">-- Sélectionnez le genre --</option>
                            <option value="male">Homme</option>
                            <option value="female">Femme</option>
                        </select>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-flag"></i>
                        <select class="form-control" name="country" id="countryP" onchange="updateCities(this, document.getElementById('cityP'))" required>
                            <option value="">-- Sélectionnez un pays --</option>
                            <?php foreach($countries as $c): ?>
                                <option value="<?= htmlspecialchars($c['pays']) ?>"><?= htmlspecialchars($c['pays']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-city"></i>
                        <select class="form-control" name="city" id="cityP" required>
                            <option value="">-- Sélectionnez une ville --</option>
                        </select>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-lock"></i><input type="password" class="form-control" name="password" placeholder="Mot de passe (8+ caractères)" minlength="8" required></div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input custom-check" name="consent" required>
                        <label class="form-check-label">J'accepte la politique de confidentialité et les conditions d'utilisation</label>
                    </div>
                    <button type="submit" class="btn btn-secondary w-100 btn-custom mb-2">Créer mon compte Patient</button>
                    <p class="text-center"><small>Déjà inscrit ? <a href="login.php" class="text-secondary">Se connecter</a></small></p>
                </form>
            </div>

            <!-- Médecin -->
            <div class="flip-card-back">
                <h3 class="text-primary text-center mb-4"><i class="fa fa-user-md"></i> Inscription Médecin</h3>
                <form action="register_doctor.php" method="POST">
                    <div class="mb-3 icon-input"><i class="fa fa-user"></i><input type="text" class="form-control" name="name" placeholder="Nom complet" required></div>
                    <div class="mb-3 icon-input"><i class="fa fa-envelope"></i><input type="email" class="form-control" name="email" placeholder="Email" required></div>
                    <div class="mb-3 icon-input"><i class="fa fa-stethoscope"></i>
                        <select class="form-control" name="specialty" required>
                            <option value="">-- Sélectionnez une spécialité --</option>
                            <?php foreach($specialties as $s): ?>
                                <option value="<?= htmlspecialchars($s['nom']) ?>"><?= htmlspecialchars($s['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-hospital"></i><input type="text" class="form-control" name="hospital" placeholder="Hôpital / Clinique" required></div>
                    <div class="mb-3 icon-input"><i class="fa fa-id-card"></i><input type="text" class="form-control" name="medical_license" placeholder="Numéro d'inscription médicale" required></div>
                    <div class="mb-3 icon-input"><i class="fa fa-phone"></i>
                        <input type="tel" class="form-control" name="phone" placeholder="+22461314707" pattern="^\+[0-9]{8,15}$" required>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-venus-mars"></i>
                        <select class="form-control" name="gender" required>
                            <option value="">-- Sélectionnez le genre --</option>
                            <option value="male">Homme</option>
                            <option value="female">Femme</option>
                        </select>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-flag"></i>
                        <select class="form-control" name="country" id="countryD" onchange="updateCities(this, document.getElementById('cityD'))" required>
                            <option value="">-- Sélectionnez un pays --</option>
                            <?php foreach($countries as $c): ?>
                                <option value="<?= htmlspecialchars($c['pays']) ?>"><?= htmlspecialchars($c['pays']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-city"></i>
                        <select class="form-control" name="city" id="cityD" required>
                            <option value="">-- Sélectionnez une ville --</option>
                        </select>
                    </div>
                    <div class="mb-3 icon-input"><i class="fa fa-lock"></i><input type="password" class="form-control" name="password" placeholder="Mot de passe (8+ caractères)" minlength="8" required></div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input custom-check" name="consent" required>
                        <label class="form-check-label">J'accepte la politique de confidentialité et les conditions d'utilisation</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-custom mb-2">Créer mon compte Médecin</button>
                    <p class="text-center"><small>Déjà inscrit ? <a href="login.php" class="text-primary">Se connecter</a></small></p>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
