<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$id = $_POST['id'];
$guard_name = $_POST['guard_name'];

$sql = "UPDATE guards
        SET guard_name='$guard_name'
        WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: guards.php");
exit();