<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$contact_number = $_POST['contact_number'];

$password = password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT
);

$fullname = trim($_POST['fullname']);

// Check if email already exists
$check = mysqli_query($conn,
    "SELECT id FROM users WHERE fullname='$fullname' LIMIT 1");

if(mysqli_num_rows($check) > 0){
    echo "
    <script>
        alert('User already exists.');
        window.history.back();
    </script>
    ";
    exit();
}

$sql = "INSERT INTO users
(
fullname,
username,
contact_number,
password,
role
)
VALUES
(
'$fullname',
'$username',
'$contact_number',
'$password',
'procurement'
)";

mysqli_query($conn,$sql);

header("Location: users.php");