<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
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
    <a class="navbar-brand" href="../index.php">Aya-ExpressDZ</a>
  </div>
</nav>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="alert alert-info text-center">Veuillez utiliser la page <a href="../login.php">login.php</a> pour accéder à l'espace admin ou client.</div>
        </div>
    </div>
</div>
<footer class="footer mt-5">
    Aya-ExpressDZ &copy; 2025. Tous droits réservés.
</footer>
</body>
</html>