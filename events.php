<?php
// Server-Sent Events endpoint for user notifications
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { http_response_code(403); echo 'Permission denied'; exit; }
$uid = intval($_SESSION['user_id']);
// headers for SSE
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
@set_time_limit(0);
$lastId = 0;
while (true) {
    if (connection_aborted()) break;
    // fetch unsent notifications for this user
    $res = mysqli_query($conn, "SELECT * FROM notifications WHERE utilisateur_id=$uid AND sent=0 ORDER BY id ASC");
    $sentIds = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $data = ['id'=>intval($row['id']), 'message'=>$row['message'], 'created_at'=>$row['created_at']];
        echo "event: notification\n";
        echo 'data: '.json_encode($data)."\n\n";
        // mark as sent
        mysqli_query($conn, "UPDATE notifications SET sent=1 WHERE id=".intval($row['id']));
        $sentIds[] = $row['id'];
        ob_flush();
        flush();
    }
    // heartbeat to keep connection alive
    echo ': heartbeat\n\n';
    ob_flush();
    flush();
    sleep(2);
}
exit;
?>