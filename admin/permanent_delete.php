<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$id = intval($_GET['id']);

mysqli_query($conn,
"DELETE FROM appointments
WHERE id=$id");

header("Location: archive.php");
exit();
?>