<?php
include '../config/init.php'; 

include '../config/database.php';

$today = date('Y-m-d');

$result = mysqli_query($conn,
"SELECT *
FROM appointments
WHERE visit_date='$today'
AND status != 'cancelled'
AND (
        status != 'departed'
        OR
        (
            status='departed'
            AND departed_at >= NOW() - INTERVAL 1 MINUTE
        )
    )
ORDER BY time_schedule ASC");

$data = [];

while($row = mysqli_fetch_assoc($result)){

    $row['can_undo_departed'] = 0;

    if(
        $row['status'] == 'departed' &&
        !empty($row['departed_at']) &&
        strtotime($row['departed_at']) >= strtotime('-1 minute')
    ){
        $row['can_undo_departed'] = 1;
    }

    $data[] = $row;
}

echo json_encode($data);
?>