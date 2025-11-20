<?php
include 'db.php';
if (isset($_POST['nom']) && isset($_POST['motdepasse'])) {
    $nom = $_POST['nom'];
    $mdp = password_hash($_POST['motdepasse'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, motdepasse, type) VALUES ('$nom', '$mdp', 'client')";
    if (mysqli_query($conn, $sql)) {
        header('Location: login.php');
        exit;
    } else {
        $erreur = "Nom déjà utilisé ou erreur";
    }
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f6f8fa; font-family: 'Montserrat', Arial, sans-serif; }
        html, body { height: 100%; width: 100%; }
        .navbar { background: #232f3e; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        .navbar-brand { font-weight: 700; color: #ff6f00 !important; letter-spacing: 1px; font-size: 1.6rem; }
        .nav-link { color: #fff !important; font-weight: 500; font-size: 1.1rem; }
        .nav-link.active, .nav-link:focus, .nav-link:hover { color: #ff6f00 !important; }
        .register-section { min-height: 80vh; display: flex; align-items: center; justify-content: center; }
        .card { border-radius: 18px; box-shadow: 0 8px 32px rgba(35,47,62,0.12); }
        .card-header { background: linear-gradient(120deg, #232f3e 60%, #ff6f00 100%); color: #fff; font-size: 1.3rem; font-weight: 700; text-align: center; border-radius: 18px 18px 0 0; }
        .btn-complaint { background: #ff6f00; color: #fff; font-weight: 600; border: none; border-radius: 8px; font-size: 1.1rem; box-shadow: 0 2px 8px rgba(255,111,0,0.12); transition: background 0.3s; }
        .btn-complaint:hover { background: #232f3e; color: #ff6f00; }
        .footer { background: #232f3e; color: #fff; text-align: center; padding: 22px 0 10px 0; font-size: 1rem; margin-top: 60px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Aya-ExpressDZ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="register.php">Register</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="login-section auth-bg">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-9">
        <div class="auth-card">
          <div class="auth-left">
            <div class="auth-logo">AE</div>
            <h3>Bienvenue</h3>
            <p>Créer un compte client et suivez vos réclamations à Oran.</p>
          </div>
          <div class="auth-right">
            <div class="card-header">Créer un compte client</div>
            <div class="card-body">
              <?php if (isset($erreur)) { echo '<div class="alert alert-danger">'.$erreur.'</div>'; } ?>
              <form method="post">
                <div class="mb-3 input-icon">
                  <i class="bi bi-person-circle"></i>
                  <input type="text" name="nom" class="form-control" required placeholder="Votre nom" value="<?php echo isset($_POST['nom'])?htmlspecialchars($_POST['nom']):''; ?>">
                </div>
                <div class="mb-3 position-relative input-icon">
                  <i class="bi bi-lock"></i>
                  <input id="passr" type="password" name="motdepasse" class="form-control" required placeholder="Mot de passe">
                  <button type="button" class="show-pass" onclick="togglePassR()"><i class="bi bi-eye"></i></button>
                </div>
                <button type="submit" class="btn btn-complaint w-100">Créer le compte</button>
              </form>
              <div class="auth-footer text-center mt-3">Vous avez déjà un compte ? <a href="login.php">Se connecter</a></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<footer class="footer mt-5">
    Aya-ExpressDZ &copy; 2025. Tous droits réservés.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassR(){ const p=document.getElementById('passr'); const i=document.querySelector('.show-pass i'); if(p.type==='password'){ p.type='text'; i.className='bi bi-eye-slash'; } else { p.type='password'; i.className='bi bi-eye'; } }
</script>
</body>
</html>