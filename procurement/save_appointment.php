<?php

include '../config/database.php';
session_start();

$visitor_name = $_POST['visitor_name'];
$company = $_POST['company'];
$expected_time = $_POST['expected_time'];
$visit_date = $_POST['visit_date'];
$visit_type = $_POST['visit_type'];
$loi_required = $_POST['loi_required'];

$procurement_id = $_SESSION['user_id'];

/* LOI VALIDATION FOR RESTRICTED AREA */
if($visit_type == "restricted" && $loi_required == "no"){
    die("LOI required for restricted area");
}

/* NEW: REQUIRE FILE IF LOI = YES */

/* REQUIRE FILE ONLY IF YES */
if(
    $loi_required == "yes" &&
    empty($_FILES['loi_file']['name'])
){
    echo "<script>
        alert('LOI file is required.');
        window.history.back();
    </script>";
    exit();
}
 
if(
    $loi_required == "yes" &&
    empty($_FILES['loi_file']['name'])
){
    echo "<script>
        alert('LOI file is required.');
        window.history.back();
    </script>";
    exit();
}


/* UPLOAD LOI */
$loi_file = "";

if(isset($_FILES['loi_file']) && !empty($_FILES['loi_file']['name'])){

    $loi_file = $_FILES['loi_file']['name'];

    move_uploaded_file(
        $_FILES['loi_file']['tmp_name'],
        "../assets/" . $loi_file
    );
}

$sql = "INSERT INTO appointments
(visitor_name,company,visit_date,expected_time,visit_type,loi_required,loi_file,procurement_id)
VALUES
('$visitor_name','$company','$visit_date','$expected_time','$visit_type','$loi_required','$loi_file','$procurement_id')";

mysqli_query($conn,$sql);

header('Location: appointments.php');
exit();
?>