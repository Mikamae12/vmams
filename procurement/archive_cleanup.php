<?php
include '../config/database.php';

/* ARCHIVE OLD THAN 30 DAYS */
mysqli_query($conn,
"INSERT INTO archives (appointment_id, action_type)
SELECT id, 'auto-archive'
FROM appointments
WHERE visit_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)");

mysqli_query($conn,
"DELETE FROM appointments
WHERE visit_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
?>