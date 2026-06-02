<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>connexion</title>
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
    body {
      background: #f8f9fa;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      font-family: 'Segoe UI', sans-serif;
      padding-top: 60px;
    }
    .card-login {
      width: 380px;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      background: #fff;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn-custom {
      border-radius: 10px;
      font-weight: 600;
      padding: 10px;
    }
    .icon-input {
      position: relative;
    }
    .icon-input i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #666;
    }
    .icon-input input {
      padding-left: 40px;
    }
  </style>
</head>
<body>

  <div class="card-login">
    <h3 class="text-center mb-4 text-success"><i class="fa fa-lock"></i> Connexion</h3>
    <form action="login_process.php" method="POST">
      <div class="mb-3 icon-input">
        <i class="fa fa-envelope"></i>
        <input type="email" class="form-control" name="email" placeholder="Email" required>
      </div>
      <div class="mb-3 icon-input">
        <i class="fa fa-lock"></i>
        <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
      </div>
      <button type="submit" class="btn btn-success w-100 btn-custom">Se connecter</button>
    </form>
    <p class="text-center mt-3">
      <small>Pas encore de compte ? <a href="form_inscription.php" class="text-decoration-none text-success">S’inscrire</a></small> <br>
      <small> <a href="forgot_password.php" class="text-decoration-none text-success">Mot de passe oublié ?</a></small>
    </p>
  </div>

<!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>
</html>