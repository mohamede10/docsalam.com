<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajax'])) {
    $nom = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $sujet = htmlspecialchars($_POST['subject'] ?? 'Sans sujet');
    $message = htmlspecialchars($_POST['message'] ?? '');

    $to = "mohamedkc237@gmail.com";
    $subject = "Nouveau message depuis le formulaire de contact de la plateforme DocSalam : " . $sujet;
    $body = "Nom : $nom\nEmail : $email\n\nMessage :\n$message";
    $headers = "From: $email\r\nReply-To: $email\r\n";

    header('Content-Type: application/json');

    if (mail($to, $subject, $body, $headers)) {
        echo json_encode(['status' => 'success', 'message' => 'Votre message a été envoyé avec succès !']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erreur lors de l\'envoi du message.']);
    }
    exit;
}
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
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
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
                <h1 class="m-0 text-primary">Doc<strong class="text-secondary">Salam</strong> 
</h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                 <a href="index.php" class="nav-item nav-link">Accueil</a>
                            <style>
                            .clignote {
                                color: red; /* couleur du texte */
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

                    <a href="about.html" class="nav-item nav-link"> <strong class="">DocSalam?</strong></a>
                    <a href="services.html" class="nav-item nav-link">Services</a>
                    <a href="contact.php" class="nav-item nav-link active">Contact</a>
                    <a href="login.php" class="nav-item nav-link">Connexion</a>
                </div>
                <a href="admin/voir_medecins.php" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block">Prendre Rendez-vous<i class="fa fa-arrow-right ms-3"></i></a>
            </div>
        </nav>
        <!-- Navbar End -->
<div class="container-xxl py-3">
    <div class="container">
        <h1 class="text-center mb-5">Contact ouvert 24/24 et 7/7</h1>
        <div class="row g-4">
            <div class="col-md-6">
                <iframe class="rounded w-100 h-100"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d251746.77777441777!2d-13.744150030347614!3d9.634524664659645!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xf1cd12aa388e129%3A0x8a66de1569d341d4!2sConakry%2C%20Guin%C3%A9e!5e0!3m2!1sfr!2s!4v1756817213550!5m2!1sfr!2s"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <div class="col-md-6">
                <div id="alertMessage"></div>

                <form id="contactForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Votre Nom" required>
                                <label for="name">Votre Nom complet</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Votre Email" required>
                                <label for="email">Votre Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Sujet" required>
                                <label for="subject">Causes</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="Votre message" id="message" name="message" style="height: 150px" required></textarea>
                                <label for="message">Description</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">Envoyer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('contactForm').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);
    formData.append('ajax', '1');

    fetch('contact.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const alertDiv = document.getElementById('alertMessage');
        alertDiv.innerHTML = `
            <div class="alert alert-${data.status === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
                ${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        if(data.status === 'success'){
            document.getElementById('contactForm').reset();
        }
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alertDiv.querySelector('.alert'));
            bsAlert.close();
        }, 5000);
    })
    .catch(() => {
        alert('Erreur serveur. Veuillez réessayer plus tard.');
    });
});
</script>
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
                                <a href="#">Accueil</a>
                                <a href="#">Mentions légales</a>
                                <a href="#">Aide</a>
                                <a href="#">FAQ</a>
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