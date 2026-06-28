<?php
session_start();

include '../config/database.php';

if(!isset($_POST['guard_id'])){
    header("Location: select_guard.php");
    exit();
}

$guard_id = intval($_POST['guard_id']);

$query = mysqli_query($conn,
    "SELECT * FROM guards WHERE id=$guard_id"
);

$guard = mysqli_fetch_assoc($query);

if(!$guard){
    header("Location: select_guard.php");
    exit();
}

/* SESSION DATA */
$_SESSION['guard_id'] = $guard['id'];
$_SESSION['guard_name'] = $guard['guard_name'];

/* 🔥 THIS IS THE MISSING PIECE */
$_SESSION['role'] = 'guard';

header("Location: monitor.php");
exit();
?>