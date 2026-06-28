<?php
include '../config/init.php'; 

include '../config/database.php';
session_start();

$id = intval($_GET['id']);
$guard_id = $_SESSION['guard_id'];
$time = date('Y-m-d H:i:s');

/* CHECK LOI */
$check = mysqli_query($conn,
"SELECT loi_required FROM appointments WHERE id=$id");

$row = mysqli_fetch_assoc($check);

if($row['loi_required'] == 'yes'){
    $note = "LOI REQUIRED visitor arrived (ID: $id)";
}else{
    $note = "Visitor arrived (no LOI required)";
}

/* UPDATE APPOINTMENT */
mysqli_query($conn,
"UPDATE appointments
SET status='arrived',
arrival_time='$time',
guard_id='$guard_id'
WHERE id=$id");

/* NOTIFICATION */
$user_id = $_SESSION['user_id'] ?? 0;

mysqli_query($conn,
"INSERT INTO notifications (user_id, message)
VALUES ($user_id, '$note')");

header("Location: monitor.php");
exit();
?>