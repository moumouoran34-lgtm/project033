<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
if (isset($_POST['type']) && isset($_POST['region']) && isset($_POST['description'])) {
    $type = $_POST['type'];
    $region = $_POST['region'];
    $desc = $_POST['description'];
  $urgence = 'Normal';
  if (!empty($_POST['urgence'])) { $urgence = $_POST['urgence']; }
    $user = $_SESSION['user_id'];
  $sql = "INSERT INTO reclamations (utilisateur_id, type_id, region_id, description, urgence, statut_id, date_creation) VALUES ($user, $type, $region, '$desc', '$urgence', 1, NOW())";
    mysqli_query($conn, $sql);
    header('Location: mes_reclamations.php');
    exit;
}
$types = mysqli_query($conn, "SELECT * FROM types_reclamation");
$regions = mysqli_query($conn, "SELECT * FROM regions");
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Déposer une réclamation</title>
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
          <a class="nav-link" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="nouvelle_reclamation.php">Déposer réclamation</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="mes_reclamations.php">Mes réclamations</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Déconnexion</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="reclamation-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7">
                <div class="card">
                    <div class="card-header">Déposer une réclamation</div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label>Type de réclamation</label>
                                <select name="type" class="form-control" required>
                                    <?php while($t = mysqli_fetch_assoc($types)) { echo '<option value="'.$t['id'].'">'.$t['nom'].'</option>'; } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Région</label>
                                <select name="region" class="form-control" required>
                                    <?php while($r = mysqli_fetch_assoc($regions)) { echo '<option value="'.$r['id'].'">'.$r['nom'].'</option>'; } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" required></textarea>
                            </div>
                            <div class="mb-3">
                              <label>Urgence</label>
                              <select name="urgence" class="form-control">
                                <option value="Normal">Normal</option>
                                <option value="Urgent">Urgent</option>
                              </select>
                            </div>
                            <button type="submit" class="btn btn-complaint w-100">Envoyer</button>
                        </form>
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