<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=masterlist.csv');

$output = fopen("php://output", "w");

/* HEADER ROW */
fputcsv($output, [
    'Visitor',
    'Company',
    'Date',
    'Arrival',
    'Departure',
    'Type',
    'Status'
]);

$result = mysqli_query($conn,
"SELECT visitor_name, company, visit_date, arrival_time, departure_time, visit_type, status 
FROM appointments 
WHERE status = 'departed'
ORDER BY departure_time DESC");

while($row = mysqli_fetch_assoc($result)){
    fputcsv($output, $row);
}

fclose($output);
exit();
?>