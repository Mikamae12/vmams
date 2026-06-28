<?php
include '../config/database.php';

$id = $_GET['id'];

/* MARK NOTIFICATION AS READ */
mysqli_query($conn,
"UPDATE notifications SET is_read=1 WHERE id=$id");

/* REDIRECT BACK */
header("Location: notifications.php");
exit();
?>