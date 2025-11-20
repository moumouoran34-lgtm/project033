<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$uid = intval($_SESSION['user_id']);
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid"));
$w = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid AND statut_id=1"));
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid AND statut_id=2"));
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid AND statut_id=3"));

$whereClauses = array();
$whereClauses[] = "r.utilisateur_id=$uid";
if (!empty($_GET['q'])) { $q = mysqli_real_escape_string($conn, $_GET['q']); $whereClauses[] = "(r.description LIKE '%$q%' OR r.id LIKE '%$q%')"; }
$where = implode(' AND ', $whereClauses);
$sql = "SELECT r.*, t.nom as type_nom, g.nom as region_nom, s.nom as statut_nom FROM reclamations r LEFT JOIN types_reclamation t ON r.type_id=t.id LEFT JOIN regions g ON r.region_id=g.id LEFT JOIN statuts s ON r.statut_id=s.id WHERE $where ORDER BY r.date_creation DESC LIMIT 20";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord client</title>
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
          <a class="nav-link active" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="nouvelle_reclamation.php">Déposer réclamation</a>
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
<section class="dashboard-section">
    <div class="container">
        <div class="row gy-4 justify-content-center">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Bienvenue <?php echo htmlspecialchars($_SESSION['user_nom']); ?> — Votre espace</div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-6 col-md-3">
                                <div class="h6">Total</div>
                                <div class="badge bg-warning text-dark"><?php echo intval($total['c']); ?></div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="h6">En attente</div>
                                <div class="badge bg-secondary"><?php echo intval($w['c']); ?></div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="h6">En cours</div>
                                <div class="badge bg-info text-dark"><?php echo intval($p['c']); ?></div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="h6">Résolu</div>
                                <div class="badge bg-success"><?php echo intval($r['c']); ?></div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <div class="col-12 col-md-8">
                                <form method="get" class="d-flex gap-2">
                                    <input name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>" class="form-control" placeholder="Rechercher (id, description)">
                                    <?php $qs = $_SERVER['QUERY_STRING']; ?>
                                    <button type="submit" class="btn btn-">Rechercher</button>
                                    <a href="export_user.php<?php if($qs) echo '?'.$qs; ?>" class="btn btn-outline-dark">Exporter CSV</a>
                                </form>
                            </div>
                            <div class="col-12 col-md-4 d-flex justify-content-center">
                                <div class="chart-card">
                                    <canvas id="userStatusChart" width="360" height="360"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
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
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['type_nom']); ?></td>
                                    <td><?php echo htmlspecialchars($row['region_nom']); ?></td>
                                    <td><?php echo htmlspecialchars(mb_strimwidth($row['description'],0,80,'...')); ?></td>
                                    <td><?php echo '<span class="badge bg-'.($row['urgence']=='Urgent'?'danger':'secondary').'">'.htmlspecialchars($row['urgence']).'</span>'; ?></td>
                                    <td><?php echo '<span class="badge bg-light text-dark">'.htmlspecialchars($row['statut_nom']).'</span>'; ?></td>
                                    <td><?php echo $row['date_creation']; ?></td>
                                </tr>
                                <?php } if (mysqli_num_rows($res) == 0) { echo '<tr><td colspan="7" class="text-center">Aucune réclamation trouvée.</td></tr>'; } ?>
                            </tbody>
                        </table>
                        </div>
                        <div class="text-end"><a href="mes_reclamations.php" class="btn btn-secondary btn-sm">Voir toutes mes réclamations</a></div>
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
<?php
    $uc1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid AND statut_id=1"));
    $uc2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid AND statut_id=2"));
    $uc3 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid AND statut_id=3"));
    $uc4 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reclamations WHERE utilisateur_id=$uid AND statut_id=4"));
?>
<script>
const canvas = document.getElementById('userStatusChart');
if (canvas) {
    const ctx2 = canvas.getContext('2d');
    const data = {
        labels: ['En attente','En cours','Résolu','Refusé'],
        datasets: [{
            data: [<?php echo intval($uc1['c']); ?>, <?php echo intval($uc2['c']); ?>, <?php echo intval($uc3['c']); ?>, <?php echo intval($uc4['c']); ?>],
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
<!-- Toast container for notifications -->
<div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
    <div id="notifContainer"></div>
</div>
<script>
if (typeof(EventSource) !== 'undefined') {
        const es = new EventSource('events.php');
        es.addEventListener('notification', function(e){
                try {
                        const d = JSON.parse(e.data);
                        showToast(d.message);
                } catch(err) { console.error(err); }
        });
        es.onerror = function(){ /* handle reconnects automatically */ };
}
function showToast(msg){
        const container = document.getElementById('notifContainer');
        const id = 't'+Date.now();
        const html = `
        <div id="${id}" class="toast align-items-center text-white bg-dark border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${msg}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
        const t = new bootstrap.Toast(document.getElementById(id), { delay: 8000 });
        t.show();
}
</script>
<script>
// staggered reveal for table rows and chart-card
document.addEventListener('DOMContentLoaded', function(){
    // chart-card reveal
    const card = document.querySelector('.chart-card');
    if (card) setTimeout(()=>card.classList.add('show'), 220);

    // table row stagger
    const rows = document.querySelectorAll('table tbody tr');
    rows.forEach((r,i)=>{
        r.classList.add('fade-in-up');
        r.style.animationDelay = (i * 60) + 'ms';
    });

    // make urgent badges pulse class
    document.querySelectorAll('span.badge').forEach(b=>{
        if (b.textContent && b.textContent.trim().toLowerCase() === 'urgent') b.classList.add('urgent');
    });
});
</script>
</body>
</html>