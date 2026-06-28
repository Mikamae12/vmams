<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$id = $_GET['id'];

$sql = "DELETE FROM guards WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: guards.php");
exit();