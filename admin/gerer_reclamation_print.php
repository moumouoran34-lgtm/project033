<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') { header('Location: ../login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: dashboard.php'); exit; }
$id = intval($_GET['id']);
$sql = "SELECT r.*, u.nom as client_nom, t.nom as type_nom, g.nom as region_nom, s.nom as statut_nom FROM reclamations r JOIN utilisateurs u ON r.utilisateur_id=u.id JOIN types_reclamation t ON r.type_id=t.id JOIN regions g ON r.region_id=g.id JOIN statuts s ON r.statut_id=s.id WHERE r.id=$id";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Imprimer réclamation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>body{background:#fff;padding:30px;} .print-card{border:1px solid #ddd;padding:20px;border-radius:8px;}</style>
</head>
<body>
<div class="container">
    <div class="print-card">
        <h3>Réclamation #<?php echo $row['id']; ?></h3>
        <p><strong>Client:</strong> <?php echo $row['client_nom']; ?></p>
        <p><strong>Type:</strong> <?php echo $row['type_nom']; ?></p>
        <p><strong>Région:</strong> <?php echo $row['region_nom']; ?></p>
        <p><strong>Urgence:</strong> <?php echo $row['urgence']; ?></p>
        <p><strong>Statut:</strong> <?php echo $row['statut_nom']; ?></p>
        <p><strong>Description:</strong><br><?php echo nl2br($row['description']); ?></p>
        <p><strong>Date:</strong> <?php echo $row['date_creation']; ?></p>
        <button class="btn btn-complaint" onclick="window.print()">Imprimer</button>
        <a href="gerer_reclamation.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary">Retour</a>
    </div>
</div>
</body>
</html>
