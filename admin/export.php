<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') { header('Location: ../login.php'); exit; }
$where = 'WHERE 1';
if (!empty($_GET['type'])) { $where .= " AND r.type_id=".intval($_GET['type']); }
if (!empty($_GET['region'])) { $where .= " AND r.region_id=".intval($_GET['region']); }
if (!empty($_GET['statut'])) { $where .= " AND r.statut_id=".intval($_GET['statut']); }
if (!empty($_GET['q'])) { $q = mysqli_real_escape_string($conn, $_GET['q']); $where .= " AND (u.nom LIKE '%$q%' OR r.description LIKE '%$q%')"; }
$sql = "SELECT r.id, u.nom as client, t.nom as type, g.nom as region, s.nom as statut, r.description, r.date_creation FROM reclamations r JOIN utilisateurs u ON r.utilisateur_id=u.id JOIN types_reclamation t ON r.type_id=t.id JOIN regions g ON r.region_id=g.id JOIN statuts s ON r.statut_id=s.id $where ORDER BY r.date_creation DESC";
$res = mysqli_query($conn, $sql);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reclamations_export.csv');
$out = fopen('php://output', 'w');
fputcsv($out, array('ID','Client','Type','Region','Statut','Description','Date'));
while($row = mysqli_fetch_assoc($res)) {
    fputcsv($out, array($row['id'],$row['client'],$row['type'],$row['region'],$row['statut'],$row['description'],$row['date_creation']));
}
fclose($out);
exit;
