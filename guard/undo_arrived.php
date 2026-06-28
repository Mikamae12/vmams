<?php

include '../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE appointments
SET status='pending',
arrival_time=NULL
WHERE id=$id");

header("Location: monitor.php");
exit();