<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';


$id = (int)$_GET['id'];

$newPassword = password_hash(
    'Password123',
    PASSWORD_DEFAULT
);

$sql = "UPDATE users
        SET password='$newPassword'
        WHERE id=$id";

if(mysqli_query($conn, $sql)){
    echo "Password reset successful!<br><br>";
    echo "<a href='users.php'>Back to Users</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>