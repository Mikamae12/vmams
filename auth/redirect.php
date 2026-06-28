<?php
include '../auth/session.php';

if(!isset($_SESSION['role'])){
    header("Location: ../index.php");
    exit();
}

switch($_SESSION['role']){

    case 'admin':
        header("Location: ../admin/dashboard.php");
        break;

    case 'procurement':
        header("Location: ../procurement/dashboard.php");
        break;

    case 'guard':
        header("Location: ../guard/select_guard.php");
        break;

    default:
        header("Location: ../index.php");
        break;
}
exit();
?>