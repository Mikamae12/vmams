<?php
include '../config/database.php';

$id = $_POST['id'];

$visitor_name = $_POST['visitor_name'];
$company = $_POST['company'];
$visit_date = $_POST['visit_date'];
$expected_time = $_POST['expected_time'];
$visit_type = $_POST['visit_type'];

$sql = "UPDATE appointments SET
visitor_name='$visitor_name',
company='$company',
visit_date='$visit_date',
expected_time='$expected_time',
visit_type='$visit_type'
WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: appointments.php");
exit();