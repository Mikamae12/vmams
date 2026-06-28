<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';
$guard_name = $_POST['guard_name'];

$sql = "INSERT INTO guards (guard_name)
        VALUES ('$guard_name')";

mysqli_query($conn, $sql);

header("Location: guards.php");
exit();