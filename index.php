<?php


session_start();
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Aya-ExpressDZ - Livraison Oran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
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
          <a class="nav-link active" href="index.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="register.php">Register</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <div class="hero-title">Aya-ExpressDZ Livraison Oran</div>
                <div class="hero-sub">Livraison express, fiable et moderne à Oran. Gérez vos réclamations en toute simplicité !</div>
                <a href="nouvelle_reclamation.php" class="btn btn-complaint mb-4">Déposer une réclamation</a>
            </div>
        </div>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <div style="font-size:2.5rem;color:#ff6f00;"><i class="bi bi-truck"></i></div>
                        <h5 class="card-title mt-2">Livraison Rapide</h5>
                        <p class="card-text">On livre vos colis partout à Oran en un temps record, même si y'a du traffic !</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <div style="font-size:2.5rem;color:#232f3e;"><i class="bi bi-shield-check"></i></div>
                        <h5 class="card-title mt-2">Sécurité</h5>
                        <p class="card-text">Vos colis sont bien protégés, on fait attention comme si c'était à nous !</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <div style="font-size:2.5rem;color:#ff6f00;"><i class="bi bi-chat-dots"></i></div>
                        <h5 class="card-title mt-2">Support Client</h5>
                        <p class="card-text">On répond vite à vos réclamations, même si c'est dimanche !</p>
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
</body>
</html>