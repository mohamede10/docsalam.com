    <?php
            require_once "config/db.php"; // connexion PDO

            // Récupérer les symptômes
            $symptomes = $pdo->query("SELECT nom FROM symptomes ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

            // Récupérer les spécialités
            $specialites = $pdo->query("SELECT nom FROM specialites ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

            // Récupérer tous les pays (distinct)
            $pays_list = $pdo->query("SELECT DISTINCT pays FROM villes ORDER BY pays")->fetchAll(PDO::FETCH_ASSOC);
            // Récupérer les médecins avec leurs spécialités
           $sql = "
            SELECT u.id, u.first_name AS nom, u.last_name AS prenom, 
                d.specialite, u.city AS ville, u.country AS pays
            FROM users u
            LEFT JOIN doctors_info d ON d.user_id = u.id
            WHERE u.role = 'medecin'
            ORDER BY u.first_name
            ";

            $medecins = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);


        ?>
    <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="utf-8">
            <title>docsalam</title>
            <meta content="width=device-width, initial-scale=1.0" name="viewport">
            <meta content="" name="keywords">
            <meta content="" name="description">

            <!-- Favicon -->
            <link href="img/favicon.ico" rel="icon">

            <!-- Google Web Fonts -->
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
            
            <!-- Icon Font Stylesheet -->
        <!-- Font Awesome (à mettre dans ton <head>) -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

            <!-- Libraries Stylesheet -->
            <link href="lib/animate/animate.min.css" rel="stylesheet">
            <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

            <!-- Customized Bootstrap Stylesheet -->
            <link href="css/bootstrap.min.css" rel="stylesheet">

            <!-- Template Stylesheet -->
            <link href="css/style.css" rel="stylesheet">


            
            <style>
                /* Effets de survol */
                h4:hover {
                    color: #28a745;
                    transition: color 0.3s ease-in-out;
                }
                .list-unstyled li i:hover {
                    color: #ffc107;
                    transform: scale(1.3);
                    transition: all 0.3s ease-in-out;
                }
                .btn-primary:hover {
                    background-color: #218838;
                    transform: translateY(-3px);
                    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                    transition: all 0.3s ease-in-out;
                }
                .about-bg img:hover {
                    transform: scale(1.05);
                    transition: transform 0.5s ease;
                }
            </style>

                <script>
                    $(document).ready(function(){
                        $(".owl-carousel").owlCarousel({
                            items: 1,            // nombre d'éléments visibles
                            loop: true,          // boucle infinie
                            margin: 0,           // marge entre les items
                            autoplay: false,     // bloque le défilement automatique
                            nav: true,           // flèches
                            dots: true           // pagination
                        });
                    });
                </script>

        </head>

        <body>

        <!-- Personnage flottant -->
         <style>
            /* Conteneur personnage */
/* Conteneur personnage */
.character {
    position: fixed;
    top: 20px;       /* <-- changé de bottom à top */
    left: 20px;      /* reste à gauche */
    background: rgba(255,255,255,0.95);
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 1s ease-in-out;
    z-index: 9999;
}

/* Image personnage */
.character-img {
    width: 50px;
    height: 100px;
}

/* Texte personnage */
.character-text {
    font-size: 0.9rem;
    font-weight: bold;
    color: #28a745;
}

/* État réduit */
.character.minimized {
    top: 20px;       /* reste en haut */
    left: 0;
    right: auto;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    padding: 5px;
    overflow: hidden;
}

.character.minimized .character-text {
    display: none;
}

         </style>
         <script>
window.addEventListener('load', () => {
    // Temps avant de réduire (en ms)
    setTimeout(() => {
        const character = document.getElementById('welcomeCharacter');
        character.classList.add('minimized');
    }, 5000); // réduit après 5 secondes
});
</script>

<div id="welcomeCharacter" class="character">
    <img src="https://previews.123rf.com/images/krisdog/krisdog1711/krisdog171100490/90663954-doctor-thumbs-up-cartoon-character-sign.jpg" alt="Personnage DocSalam" class="character-img">
    <div class="character-text">
        Bonjour, bienvenue chez <strong>DocSalam</strong> ! 
        <br> Meilleure santé à vous !
    </div>
</div>  <!-- Personnage flottant -->

            <div class="container-xxl bg-white p-0">
                <!-- Spinner Start -->
                <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                        <span class="sr-only">DocSalam...</span>
                    </div>
                </div>
                <!-- Spinner End -->

                <!-- Navbar Start -->
                <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
                    <a href="index.php" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
                <h1 class="m-0 text-primary">Doc<strong class="text-secondary">Salam</strong> </h1>
                    </a>
                    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto p-4 p-lg-0">
                        
                                    <style>
                                    .clignote {
                                        color: rgb(0, 0, 0); /* couleur du texte */
                                        font-weight: bold;
                                        animation: clignoter 10s linear infinite;
                                    }

                                    @keyframes clignoter {
                                        0%, 50%, 100% {
                                            opacity: 2;
                                        }
                                        25%, 75% {
                                            opacity: 0;
                                        }
                                    }
                                    </style>
                            <a href="admin/voir_medecins.php" class="nav-item nav-link clignote text-success">Trouvez un medecin<strong class="clignote text-success" ></strong></a>
                            <a href="about.html" class="nav-item nav-link">A propos <strong class="clignote text-success" ></strong></a>
                            <a href="services.html" class="nav-item nav-link">Services</a>
                            <a href="https://wa.me/+224613147070" class="nav-item nav-link">Contact</a>
                            <a href="login.php" class="nav-item nav-link">Connexion</a>
                        </div>
                        <a href="admin/voir_medecins.php" class="btn btn-secondary rounded-0 py-4 px-lg-5 d-none d-lg-block">Prendre Rendez-vous<i class="fa fa-arrow-right ms-3"></i></a>
                    </div>
                </nav>
                <!-- Navbar End -->

                <!-- Carousel Start -->
                <div class="container-fluid p-0">
                    <div class="owl-carousel header-carousel position-relative">
                        <div class="owl-carousel-item position-relative">
                            <img class="img-fluid" src="img/405.jpg" alt="">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                                <div class="container">
                                    <div class="row justify-content-start">
                                        <div class="col-10 col-lg-12"> <br>
                                            <h1 class="display-3 text-white animated slideInDown mb-4">Ma SANTE <strong class="text-success">DocSalam</strong> </h1>
                                            <p class="fs-5 fw-medium text-white mb-4 pb-2" style="text-align: justify;">
                                                Vivez une expérience médicale simple et rapide. 
                                                Avec <strong>DocSalam</strong>, <br> consultez des médecins certifiés, obtenez des conseils et prenez <br> rendez-vous en quelques clics, où que vous soyez.
                                            </p>
                                        <a href="admin/voir_medecins.php" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft rounded-pill">
                                            <i class="bi bi-calendar-plus"></i> Prendre Rendez-vous
                                        </a>
                                         <a href="admin/voir_medecins.php" class="btn btn-secondary py-md-3 px-md-5 animated slideInRight rounded-pill">
                                                <i class="bi bi-people"></i> Voir nos Médecins
                                        </a>                                 
                                        </div>
                                    </div>
                                    
                                </div>

                            </div>
                        </div>
                        <div class="owl-carousel-item position-relative">
                            <img class="img-fluid" src="img/4040.jpg" alt="">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                                <div class="container">
                                    <div class="row justify-content-start">
                                    <div class="col-10 col-lg-8">
                                        <h1 class="display-3 text-white animated slideInDown mb-4">Consultation en ligne</h1>
                                        <p class="fs-5 fw-medium text-white mb-4 pb-2">
                                            Accédez facilement à des médecins qualifiés depuis chez vous. Prenez rendez-vous en ligne, consultez vos résultats et recevez des conseils médicaux en toute sécurité, sans vous déplacer.
                                        </p>
                                       <a href="admin/assistance.php" class="btn btn-secondary py-md-3 px-md-5 animated slideInRight rounded-pill">
                                            <i class="bi bi-people"></i> <i class="bi bi-chat-dots"></i> Assistance et conseils
                                        </a>
                                        <a href="#" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft rounded-pill">
                                          <i class="fas fa-ambulance text-white"></i> Services d'urgences
                                        </a>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Carousel End -->
                <!-- Début recherche -->
                        
    <!-- Début recherche -->
                        <div class="d-flex justify-content-center my-2">
                            <form method="GET" action="admin/voir_medecins.php" class="row g-2" style="max-width: 1000px; width: 100%;">
                                <div class="row g-2">
                                    <!-- Symptôme 
                                    <div class="col-md-2 about-bg">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-0">
                                                <i class="fas fa-user-md text-primary"></i>
                                            </span>
                                        <input class="form-control" list="symptomes" placeholder="Symptôme..." name="symptome">
                                                <datalist id="symptomes">
                                                    <?php foreach($symptomes as $s): ?>
                                                        <option value="<?= htmlspecialchars($s['nom']) ?>"></option>
                                                    <?php endforeach; ?>
                                                </datalist>
                                        </div>
                                    </div>-->

                                    <!-- Spécialité -->
                                    <div class="col-md-3 about-bg">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-0">
                                                <i class="fas fa-stethoscope text-success"></i>
                                            </span>
                                        <input class="form-control" list="specialites" placeholder="Spécialité médicale" name="specialite">
                                            <datalist id="specialites">
                                                <?php foreach($specialites as $sp): ?>
                                                    <option value="<?= htmlspecialchars($sp['nom']) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>

                                    <!-- Pays -->
                                    <div class="col-md-4 about-bg">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-0">
                                                <i class="fas fa-flag text-danger"></i>
                                            </span>
                                            <select class="form-select" id="pays" name="pays">
                                                <option value="">Sélectionner le pays</option>
                                                <?php foreach($pays_list as $p): ?>
                                                    <option value="<?= htmlspecialchars($p['pays']) ?>"><?= htmlspecialchars($p['pays']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                                                        </div>
                                    </div>

                                    <!-- Ville (sera rempli via AJAX) -->
                                    <div class="col-md-4 about-bg">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-0">
                                                <i class="fas fa-map-marker-alt text-danger"></i>
                                            </span>
                                        <select class="form-select" id="ville" name="ville">
                                                <option value="">Sélectionner la ville</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Bouton -->
                                    <div class="col-md-1 about-bg">
                                        <button class="btn btn-success w-100" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    
                                    </div>
                                </div>
                            </form>
                    
                        </div>
        <!-- Fin re cherche -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        $('#pays').change(function(){
            var pays = $(this).val();
            if(pays !== ''){
                $.ajax({
                    url: 'ajax_villes.php',
                    method: 'POST',
                    data: {pays: pays},
                    success: function(data){
                        $('#ville').html(data);
                    }
                });
            } else {
                $('#ville').html('<option value="">Sélectionner la ville</option>');
            }
        });
    });
    </script>                           
                <!-- Fin recherche -->

                        <!-- Counters Start -->
                                <div class="container py-3">
                                
                                    <div class="row text-center g-4">

                                        <!-- Médecins connectés -->
                                        <div class="col-md-3">
                                            <div class="p-4 bg-white shadow-lg d-flex flex-column align-items-center" style="border-radius: 20px; transition: 0.3s;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-user-md fa-2x text-primary me-2"></i>
                                                    <h2 class="counter fw-bold text-dark mb-0" data-target="120">0</h2>
                                                </div>
                                                <p class="mb-0 text-muted">Médecins connectés</p>
                                            </div>
                                        </div>

                                        <!-- Consultations en ligne -->
                                        <div class="col-md-3">
                                            <div class="p-4 bg-white shadow-lg d-flex flex-column align-items-center" style="border-radius: 20px; transition: 0.3s;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-stethoscope fa-2x text-success me-2"></i>
                                                    <h2 class="counter fw-bold text-dark mb-0" data-target="350">0</h2>
                                                </div>
                                                <p class="mb-0 text-muted">Consultations en ligne</p>
                                            </div>
                                        </div>

                                        <!-- Patients satisfaits -->
                                        <div class="col-md-3">
                                            <div class="p-4 bg-white shadow-lg d-flex flex-column align-items-center" style="border-radius: 20px; transition: 0.3s;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-smile-beam fa-2x text-success me-2"></i>
                                                    <h2 class="counter fw-bold text-dark mb-0" data-target="500">0</h2>
                                                </div>
                                                <p class="mb-0 text-muted">Patients satisfaits</p>
                                            </div>
                                        </div>

                                        <!-- Consultations terminées -->
                                        <div class="col-md-3">
                                            <div class="p-4 bg-white shadow-lg d-flex flex-column align-items-center" style="border-radius: 20px; transition: 0.3s;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-check-circle fa-2x text-success me-2"></i>
                                                    <h2 class="counter fw-bold text-dark mb-0" data-target="200">0</h2>
                                                </div>
                                                <p class="mb-0 text-muted">Consultations terminées</p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- Counters End -->

                                <script>
                                // Animation des compteurs
                                const counters = document.querySelectorAll('.counter');
                                counters.forEach(counter => {
                                    const updateCount = () => {
                                        const target = +counter.getAttribute('data-target');
                                        const count = +counter.innerText;
                                        const increment = target / 200; // vitesse

                                        if(count < target) {
                                            counter.innerText = Math.ceil(count + increment);
                                            setTimeout(updateCount, 10);
                                        } else {
                                            counter.innerText = target;
                                        }
                                    };
                                    updateCount();
                                });
                                </script>

                                        <!-- About Start -->
                        <div class="container-xxl py-2">
                            <div class="container">
                                <div class="row g-5 align-items-center">
                                    
                                    <!-- Nouveau visuel inspirant -->
                        <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                            <div class="row g-4 text-left ">   
                      
                        <p>
                        Avec DocSalam, prenez rendez-vous facilement avec nos médecins qualifiés 
                        dans plusieurs spécialités (Cardiologie, Pédiatrie, Neurologie, etc.).<br>
                        ✔️ Gagnez du temps<br>
                        ✔️ Accédez à des médecins validés<br>
                        ✔️ Suivi de vos consultations en ligne
                        </p>
                    <!-- bloc étapes -->
                    <div class="steps ">
                    <div class="step orange">
                        <img src="https://cdn-icons-png.flaticon.com/512/3774/3774299.png" alt="Médecin">
                         <h5 class="text-white">Médecin disponible</h5> <span>1</span>
                    </div>
                    <div class="step green">
                        <img src="https://cdn-icons-png.flaticon.com/512/854/854878.png" alt="Carte">
                         <h5 class="text-white">Trouvez un lieu de soins</h5> <span>2</span>
                    </div>
                    <div class="step pink">
                        <img src="https://cdn-icons-png.flaticon.com/512/159/159832.png" alt="Appel">
                        <h5 class="text-white"> Appelez DocSalam<br>+224 613 147 070 </h5> <span >3</span>
                    </div> 
                    </div>
                 </div>
                </div>
                <!-- Texte -->
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <h3 class="mb-4">
                        <strong class="text-success">Doc</strong>
                        <strong class="text-secondary">Salam</strong>
                        votre santé, notre priorité 
                    </h3>

                    <p class="mb-4" style="text-align: justify;">
                        DocSalam est une plateforme en ligne innovante de mise en relation entre <strong>patients</strong> et <strong>professionnels de santé</strong>. 
                        Elle facilite l’accès aux soins en permettant aux utilisateurs de <strong>trouver rapidement un praticien</strong>, 
                        de <strong>prendre rendez-vous en quelques clics</strong>, et de bénéficier d’un accompagnement personnalisé tout au long de leur parcours.
                    </p>

                    <div class="row mb-4 ">
                        <div class="col-6 mb-3 d-flex align-items-center">
                            <i class="fas fa-calendar-check text-success fa-lg me-2"></i>
                            <span>Rendez-vous en ligne</span>
                        </div>
                        <div class="col-6 mb-3 d-flex align-items-center">
                            <i class="fas fa-user-md text-primary fa-lg me-2"></i>
                            <span>Médecins certifiés</span>
                        </div>
                        <div class="col-6 mb-3 d-flex align-items-center">
                            <i class="fas fa-video text-info fa-lg me-2"></i>
                            <span>Téléconsultation rapide</span>
                        </div>
                        <div class="col-6 mb-3 d-flex align-items-center">
                            <i class="fas fa-lock text-dark fa-lg me-2"></i>
                            <span>Plateforme sécurisée</span>
                        </div>
                    </div>
                    <p style="text-align: justify;">
                        En particulier, <strong>jeunes</strong>, <strong>femmes enceintes</strong>, 
                        <strong>malades chroniques</strong> et habitants de zones éloignées 
                        peuvent accéder facilement à des soins de qualité grâce à DocSalam.
                    </p>
                    <a class="btn btn-secondary py-3 px-5 mt-3 rounded-pill shadow" href="about.html">
                        Découvrir DocSalam
                    </a>
                </div>
            </div>
        </div>
    </div>

   <style>
  .left h2 { 
    margin-bottom: 10px; 
  }
  .left p { 
    font-size: 14px; 
    line-height: 1.6; 
    color: #444; 
  }
  /* bloc étapes */
  .steps { 
    display: flex; 
    flex-direction: column; 
    gap: 15px; 
    margin-top: 20px; 
  }
  .step {
    border-radius: 50px 0 50px 50px;
    color: #fff; 
    padding: 15px; 
    font-weight: bold;
    display: flex; 
    align-items: center; 
    justify-content: space-between; /* texte à gauche, numéro à droite */
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    font-size: 14px;
  }
  .step img { 
    width: 40px; 
    height: 40px; 
    margin-right: 10px;
  }

  /* Numéros */
  .step span {
    font-size: 24px;      /* agrandi */
    font-weight: 900;     /* bien gras */
    background: rgba(255, 255, 255, 0.25); 
    padding: 5px 12px;
    border-radius: 50%;   /* cercle */
    min-width: 38px;
    text-align: center;
  }

  .step.orange { background: #ff7043; }
  .step.green  { background: #43a047; }
  .step.pink   { background: #d81b60; }
</style>

  
    <!-- About End -->

        <!-- Section "Comment ça marche ?" avec menu déroulant -->
        <div class="container-xxl py-3 text-white">
            <div class="container">

                <!-- Titre cliquable -->
                <h5 class="text-center mb-2">
                    <a class="text-white text-decoration-none " data-bs-toggle="collapse" href="#collapseHowItWorks" role="button" aria-expanded="false" aria-controls="collapseHowItWorks ">
                        <strong class="text-success">DocSalam comment ça marche ?</strong> <i class="fa fa-chevron-down ms-2 clignote text-success"></i>
                    </a>
                </h5>

                <!-- Contenu déroulant -->
                <div class="collapse" id="collapseHowItWorks">
                    <div class="row g-2 text-center mt-2 text-success border rounded-pill">
                        <div class="col-lg-3 col-sm-6">
                            <i class="fa fa-search fa-2x mb-3"></i>
                            <h5>1. Recherchez un médecin</h5>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <i class="fa fa-calendar-check fa-2x mb-3"></i>
                            <h5>2. Prenez rendez-vous</h5>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <i class="fa fa-laptop-medical fa-2x mb-3"></i>
                            <h5>3. Consultez en ligne</h5>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <i class="fa fa-file-medical fa-2x mb-3"></i>
                            <h5>4. Recevez vos résultats</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fin Témoignages -->

            <!-- Footer Start -->
        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-1">
                <div class="row g-5">
                    <!-- À propos de l'entreprise -->
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">DocSalam</h5>
                        <p style="text-align: justify;">
                            Votre santé, notre priorité. Consultez un médecin en ligne et obtenez des conseils médicaux facilement, 
                            avec un accompagnement de praticiens compétents à chaque étape de votre parcours santé.
                        </p>
                    </div>

                    <!-- Liens rapides -->
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Liens rapides</h5>
                        <a class="btn btn-link text-white-50" href="#">À propos</a>
                        <a class="btn btn-link text-white-50" href="#">Services</a>
                        <a class="btn btn-link text-white-50" href="#">Prendre rendez-vous</a>
                        <a class="btn btn-link text-white-50" href="#">Contact</a>
                        <a class="btn btn-link text-white-50" href="#">FAQ</a>
                    </div>

                    <!-- Contact -->
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Contact</h5>
                        <p class="mb-2"><i class="fa fa-map-marker-alt text-success me-3"></i>Conakry, Guinée</p>
                        <p class="mb-2"><i class="fa fa-phone-alt text-success me-3"></i>+224 613 147 070</p>
                        <p class="mb-2"><i class="fa fa-envelope text-success me-3"></i>contact@docsalam.com</p>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <!-- Partenaires -->
        <div class="col-lg-3 col-md-6">
            <h5 class="text-white mb-4">Nos Partenaires</h5>
            <div class="row g-2">
                <div class="col-6">
                    <img src="img/partenaire1.png" alt="Partenaire 1" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;">
                </div>
                <div class="col-6">
                    <img src="img/partenaire2.png" alt="Partenaire 2" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;">
                </div>
                <div class="col-6">
                    <img src="img/partenaire3.png" alt="Partenaire 3" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;">
                </div>
                <div class="col-6">
                    <img src="img/partenaire4.png" alt="Partenaire 4" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;">
                </div>
            </div>
        </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="container">
                <div class="copyright py-3">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; <a class="border-bottom" href="#">DocSalam</a>, Tous droits réservés. 
                            Développé par <a class="border-bottom" href="https://cotechservices.com">COTECH SERVICES</a>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <a href="index.php">Accueil</a>
                                <a href="mentions-legales.php">Mentions légales</a>
                                <a href="https://wa.me/+224613147070">Aide</a>
                                <a href="faq.php">FAQ</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
                <!-- Back to Top
                <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a> -->
            </div>
            <!-- JavaScript Libraries -->
            <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        
            <script src="lib/easing/easing.min.js"></script>
            <script src="lib/waypoints/waypoints.min.js"></script>
            <script src="lib/owlcarousel/owl.carousel.min.js"></script>
            <script src="lib/wow/wow.min.js"></script>
            <!-- Template Javascript -->
            <script src="js/main.js"></script>
        </body>
        </html>