<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

/* DELETE ALL CANCELLED RECORDS */
mysqli_query($conn,
"DELETE FROM appointments WHERE status='cancelled'");

header("Location: archive.php");
exit();
?>