<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$password = trim($_POST['guard_password']);

mysqli_query($conn,
"UPDATE settings
SET guard_password='$password'
WHERE id=1");

echo "
<script>
alert('Guard Station Password Updated Successfully');
window.location='dashboard.php';
</script>
";
exit();
?>