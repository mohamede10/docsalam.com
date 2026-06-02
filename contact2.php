<?php
// contact.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // PHPMailer via Composer

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])){
    $name = strip_tags(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST['subject'] ?? ''));
    $message = strip_tags(trim($_POST['message'] ?? ''));

    header('Content-Type: application/json');

    if(!$name || !$email || !$subject || !$message){
        echo json_encode(['status' => 'error', 'message' => 'Tous les champs sont requis.']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Paramètres SMTP (Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';       
        $mail->SMTPAuth = true;
        $mail->Username = 'tonemail@gmail.com'; // ton email SMTP
        $mail->Password = 'tonmotdepasse';      // mot de passe SMTP ou App Password Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Destinataire et expéditeur
        $mail->setFrom('tonemail@gmail.com', 'DocSalam'); 
        $mail->addAddress('mohamedkc237@gmail.com'); 
        $mail->addReplyTo($email, $name);

        // Contenu du mail
        $mail->Subject = $subject;
        $mail->Body = "Nom: $name\nEmail: $email\nSujet: $subject\nMessage:\n$message";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Votre message a été envoyé avec succès !']);

    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo); // log serveur
        echo json_encode(['status' => 'error', 'message' => 'Impossible d’envoyer le message. Veuillez réessayer plus tard.']);
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>DocSalam - Contact</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="img/favicon.ico" rel="icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="text-center mb-5">Contact ouvert 24/24 et 7/7</h1>
        <div class="row g-4">
            <!-- Carte Google Maps -->
            <div class="col-md-6">
                <iframe class="rounded w-100 h-100"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d251746.77777441777!2d-13.744150030347614!3d9.634524664659645!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xf1cd12aa388e129%3A0x8a66de1569d341d4!2sConakry%2C%20Guin%C3%A9e!5e0!3m2!1sfr!2s!4v1756817213550!5m2!1sfr!2s"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <!-- Formulaire de contact -->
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
        const alertDiv = document.getElementById('alertMessage');
        alertDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Une erreur est survenue. Veuillez réessayer plus tard.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
    });
});
</script>

<!-- Footer Start -->
<div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
    <div class="container py-1">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-4">DocSalam</h5>
                <p style="text-align: justify;">
                    Votre santé, notre priorité. Consultez un médecin en ligne et obtenez des conseils médicaux facilement, 
                    avec un accompagnement de praticiens compétents à chaque étape de votre parcours santé.
                </p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-4">Liens rapides</h5>
                <a class="btn btn-link text-white-50" href="#">À propos</a>
                <a class="btn btn-link text-white-50" href="#">Services</a>
                <a class="btn btn-link text-white-50" href="#">Prendre rendez-vous</a>
                <a class="btn btn-link text-white-50" href="#">Contact</a>
                <a class="btn btn-link text-white-50" href="#">FAQ</a>
            </div>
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
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-4">Nos Partenaires</h5>
                <div class="row g-2">
                    <div class="col-6"><img src="img/partenaire1.png" alt="Partenaire 1" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;"></div>
                    <div class="col-6"><img src="img/partenaire2.png" alt="Partenaire 2" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;"></div>
                    <div class="col-6"><img src="img/partenaire3.png" alt="Partenaire 3" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;"></div>
                    <div class="col-6"><img src="img/partenaire4.png" alt="Partenaire 4" class="img-fluid bg-white p-2" style="height:60px; width:100%; object-fit:contain; border-radius:8px;"></div>
                </div>
            </div>
        </div>
    </div>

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

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
