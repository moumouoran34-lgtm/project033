<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') { header('Location: ../login.php'); exit; }
    $types = mysqli_query($conn, "SELECT * FROM types_reclamation");
    $regions = mysqli_query($conn, "SELECT * FROM regions");
    $statuts = mysqli_query($conn, "SELECT * FROM statuts");
    $whereClauses = array();
    if (!empty($_GET['type'])) { $whereClauses[] = 'r.type_id=' . intval($_GET['type']); }
    if (!empty($_GET['region'])) { $whereClauses[] = 'r.region_id=' . intval($_GET['region']); }
    if (!empty($_GET['statut'])) { $whereClauses[] = 'r.statut_id=' . intval($_GET['statut']); }
    if (!empty($_GET['q'])) { $q = mysqli_real_escape_string($conn, $_GET['q']); $whereClauses[] = "(u.nom LIKE '%$q%' OR r.description LIKE '%$q%')"; }
    $where = '';
    if (count($whereClauses) > 0) { $where = ' AND ' . implode(' AND ', $whereClauses); }
    $sql = "SELECT r.*, u.nom as client_nom, t.nom as type_nom, g.nom as region_nom, s.nom as statut_nom FROM reclamations r JOIN utilisateurs u ON r.utilisateur_id=u.id JOIN types_reclamation t ON r.type_id=t.id JOIN regions g ON r.region_id=g.id JOIN statuts s ON r.statut_id=s.id WHERE 1 $where ORDER BY r.date_creation DESC";
    $res = mysqli_query($conn, $sql);
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="../index.php">Aya-ExpressDZ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Déconnexion</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="admin-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-12">
                <div class="card">
                    <div class="card-header">Tableau de bord administrateur</div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12 col-md-3 text-center">
                                <?php $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations")); ?>
                                <div class="h5">Total réclamations</div>
                                <div class="badge bg-warning text-dark"><?php echo $total['c']; ?></div>
                            </div>
                            <div class="col-12 col-md-3 text-center">
                                <?php $w = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE statut_id=1")); ?>
                                <div class="h5">En attente</div>
                                <div class="badge bg-secondary"><?php echo $w['c']; ?></div>
                            </div>
                            <div class="col-12 col-md-3 text-center">
                                <?php $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE statut_id=2")); ?>
                                <div class="h5">En cours</div>
                                <div class="badge bg-info text-dark"><?php echo $p['c']; ?></div>
                            </div>
                            <div class="col-12 col-md-3 text-center">
                                <?php $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE statut_id=3")); ?>
                                <div class="h5">Résolu</div>
                                <div class="badge bg-success"><?php echo $r['c']; ?></div>
                            </div>
                        </div>
                        <form method="get" class="mb-3">
                            <div class="row g-2">
                                <div class="col-12 col-md-3">
                                    <input name="q" class="form-control" placeholder="Recherche (client, desc)">
                                </div>
                                <div class="col-12 col-md-2">
                                    <select name="type" class="form-control">
                                        <option value="">Type</option>
                                        <?php mysqli_data_seek($types,0); while($t = mysqli_fetch_assoc($types)) { echo '<option value="'.$t['id'].'">'.$t['nom'].'</option>'; } ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-2">
                                    <select name="region" class="form-control">
                                        <option value="">Région</option>
                                        <?php mysqli_data_seek($regions,0); while($r = mysqli_fetch_assoc($regions)) { echo '<option value="'.$r['id'].'">'.$r['nom'].'</option>'; } ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-2">
                                    <select name="statut" class="form-control">
                                        <option value="">Statut</option>
                                        <?php mysqli_data_seek($statuts,0); while($s = mysqli_fetch_assoc($statuts)) { echo '<option value="'.$s['id'].'">'.$s['nom'].'</option>'; } ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3 d-flex gap-2">
                                    <button type="submit" class="btn btn-complaint">Filtrer</button>
                                    <?php $qs = $_SERVER['QUERY_STRING']; ?>
                                    <a href="export.php<?php if($qs) echo '?'.$qs; ?>" id="exportBtn" class="btn btn-outline-dark">Exporter CSV</a>
                                </div>
                            </div>
                        </form>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Type</th>
                                    <th>Région</th>
                                    <th>Description</th>
                                    <th>Urgence</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($res)) { ?>
                                <tr>
                                    <td><?php echo $row['client_nom']; ?></td>
                                    <td><?php echo $row['type_nom']; ?></td>
                                    <td><?php echo $row['region_nom']; ?></td>
                                    <td><?php echo $row['description']; ?></td>
                                    <td><?php echo $row['urgence']; ?></td>
                                    <td><span class="badge bg-light text-dark"><?php echo $row['statut_nom']; ?></span></td>
                                    <td><?php echo $row['date_creation']; ?></td>
                                    <td><a href="gerer_reclamation.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Traiter</a></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                                                <a href="logout.php" class="btn btn-secondary float-end">Déconnexion</a>
                        <div class="mt-4 d-flex justify-content-center">
                            <div class="chart-card">
                                <canvas id="statusChart" width="360" height="360"></canvas>
                            </div>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const canvas = document.getElementById('statusChart');
if (canvas) {
    const ctx2 = canvas.getContext('2d');
    const data = {
        labels: ['En attente','En cours','Résolu','Refusé'],
        datasets: [{
            data: [<?php $c1=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM reclamations WHERE statut_id=1")); echo intval($c1['c']); ?>, <?php $c2=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM reclamations WHERE statut_id=2")); echo intval($c2['c']); ?>, <?php $c3=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM reclamations WHERE statut_id=3")); echo intval($c3['c']); ?>, <?php $c4=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM reclamations WHERE statut_id=4")); echo intval($c4['c']); ?>],
            backgroundColor: ['#ffb74d','#4dd0e1','#66bb6a','#ef5350'],
            hoverOffset: 8,
            borderColor: '#fff',
            borderWidth: 2
        }]
    };
    new Chart(ctx2, {
        type: 'doughnut',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 1,
            cutout: '45%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12, boxWidth: 12 } },
                tooltip: { bodyFont: { size: 13 } }
            },
            layout: { padding: 12 }
        }
    });
}
</script>
</body>
</html>