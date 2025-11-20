<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = intval($_SESSION['user_id']);
$whereClauses = ["r.utilisateur_id=$uid"];
if (!empty($_GET['q'])) { $q = mysqli_real_escape_string($conn, $_GET['q']); $whereClauses[] = "(r.description LIKE '%$q%' OR r.id LIKE '%$q%')"; }
$where = implode(' AND ', $whereClauses);
$sql = "SELECT r.id, u.nom as client, t.nom as type, g.nom as region, r.description, r.urgence, s.nom as statut, r.date_creation FROM reclamations r LEFT JOIN utilisateurs u ON r.utilisateur_id=u.id LEFT JOIN types_reclamation t ON r.type_id=t.id LEFT JOIN regions g ON r.region_id=g.id LEFT JOIN statuts s ON r.statut_id=s.id WHERE $where ORDER BY r.date_creation DESC";
$res = mysqli_query($conn, $sql);
$filename = 'mes_reclamations_'.date('Ymd_His').'.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$filename.'"');
$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Client','Type','Region','Description','Urgence','Statut','Date']);
while ($row = mysqli_fetch_assoc($res)) {
    fputcsv($out, [$row['id'],$row['client'],$row['type'],$row['region'],$row['description'],$row['urgence'],$row['statut'],$row['date_creation']]);
}
fclose($out);
exit;
?>