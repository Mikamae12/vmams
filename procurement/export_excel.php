<?php
include '../config/database.php';
session_start();

/* OPTIONAL SECURITY CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'procurement'){
    header("Location: ../index.php");
    exit();
}

/* HEADERS FOR EXCEL FILE */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=visitor_masterlist.xls");
header("Pragma: no-cache");
header("Expires: 0");

/* QUERY (ALL DATA OR YOU CAN FILTER LATER) */
$result = mysqli_query($conn,
"SELECT appointments.*, guards.guard_name
FROM appointments
LEFT JOIN guards ON appointments.guard_id = guards.id
WHERE appointments.status = 'departed'
ORDER BY visit_date DESC");
/* TABLE HEADER */
echo "Visitor Name\tCompany\tVisit Date\tLOI Required\tStatus\tArrival Time\tDeparture Time\tGuard In Charge\n";

/* DATA LOOP */
while($row = mysqli_fetch_assoc($result)){

    echo $row['visitor_name']."\t".
         $row['company']."\t".
         $row['visit_date']."\t".
         $row['loi_required']."\t".
         $row['status']."\t".
         $row['arrival_time']."\t".
         $row['departure_time']."\t".
         $row['guard_name']."\n";
}

exit();
?>