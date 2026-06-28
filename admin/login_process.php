<?php

session_start();

include '../config/database.php';

$username = mysqli_real_escape_string(
    $conn,
    $_POST['username']
);

$password = $_POST['password'];

$sql = "SELECT * FROM users
        WHERE username='$username'
        AND role='admin'
        LIMIT 1";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);

    if(password_verify($password,$user['password'])){

        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['fullname'];

        header("Location: dashboard.php");
        exit();

    }else{

        echo "Invalid Password";

    }

}else{

    echo "Admin Account Not Found";

}