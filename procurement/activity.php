<?php
include '../auth/session.php';
include '../config/database.php';

if(isset($_SESSION['user_id'])){

$time = date('Y-m-d H:i:s');

mysqli_query($conn,
"UPDATE users SET last_activity='$time'
WHERE id=".$_SESSION['user_id']);

}
?>