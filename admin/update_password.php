<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$id = $_POST['id'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

/* VALIDATION: MATCH */
if($password !== $confirm){
    echo "
    <script>
        alert('Passwords do not match');
        window.history.back();
    </script>
    ";
    exit();
}

/* VALIDATION: LENGTH */
if(strlen($password) < 8){
    echo "
    <script>
        alert('Password must be at least 8 characters long');
        window.history.back();
    </script>
    ";
    exit();
}

/* VALIDATION: LETTER + NUMBER */
if(!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)){
    echo "
    <script>
        alert('Password must contain both letters and numbers');
        window.history.back();
    </script>
    ";
    exit();
}

/* HASH */
$hashed = password_hash($password, PASSWORD_DEFAULT);

/* UPDATE */
$sql = "UPDATE users
        SET password='$hashed'
        WHERE id=$id";

if(mysqli_query($conn, $sql)){
    echo "
    <script>
        alert('Password updated successfully');
        window.location='users.php';
    </script>
    ";
    exit();
}else{
    echo "
    <script>
        alert('Error updating password');
        window.history.back();
    </script>
    ";
    exit();
}
?>