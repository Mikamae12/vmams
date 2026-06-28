<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$id = $_POST['id'];

$fullname = $_POST['fullname'];


$username = $_POST['username'];
$contact_number = $_POST['contact_number'];

mysqli_query(
$conn,
"UPDATE users
SET
fullname='$fullname',
username='$username',
contact_number= '$contact_number'
WHERE id=$id"
);

header("Location: users.php");