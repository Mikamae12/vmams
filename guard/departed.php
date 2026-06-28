<?php
include '../config/init.php';
include '../config/database.php';
session_start();

$id = intval($_GET['id']);
$time = date('Y-m-d H:i:s');

mysqli_query($conn,
"UPDATE appointments
SET status='departed',
departure_time='$time',
departed_at='$time'
WHERE id=$id");

header("Location: monitor.php");
exit();
?>