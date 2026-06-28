<?php

include '../config/database.php';
session_start();

$id = $_SESSION['user_id'];
$status = $_GET['status'];

mysqli_query($conn,
"UPDATE users SET status='$status'
WHERE id=$id");

header("Location: dashboard.php");
exit();