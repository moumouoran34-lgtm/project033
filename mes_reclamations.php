<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user = $_SESSION['user_id'];
$sql = "SELECT r.*, t.nom as type_nom, g.nom as region_nom, s.nom as statut_nom FROM reclamations r JOIN types_reclamation t ON r.type_id=t.id JOIN regions g ON r.region_id=g.id JOIN statuts s ON r.statut_id=s.id WHERE r.utilisateur_id=$user ORDER BY r.date_creation DESC";
$res = mysqli_query($conn, $sql);
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de vos réclamations</title>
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
          <a class="nav-link" href="nouvelle_reclamation.php">Déposer réclamation</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="mes_reclamations.php">Mes réclamations</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Déconnexion</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="mesrec-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10">
                <div class="card">
                    <div class="card-header">Suivi de vos réclamations</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                 <tr style="background:#ff6f00;color:#fff;">
                                   <th>Type</th>
                                   <th>Région</th>
                                   <th>Description</th>
                                   <th>Urgence</th>
                                   <th>Statut</th>
                                   <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($res)) { ?>
                                <tr>
                                    <td><?php echo $row['type_nom']; ?></td>
                                    <td><?php echo $row['region_nom']; ?></td>
                                    <td><?php echo $row['description']; ?></td>
                                     <td><?php echo $row['urgence']; ?></td>
                                     <td><?php echo $row['statut_nom']; ?></td>
                                     <td><?php echo $row['date_creation']; ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <a href="dashboard.php" class="btn btn-secondary">Retour</a>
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