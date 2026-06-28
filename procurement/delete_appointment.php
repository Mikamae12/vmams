<?php
include '../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE appointments SET status='cancelled' WHERE id=$id");

header("Location: appointments.php");
exit();
?>