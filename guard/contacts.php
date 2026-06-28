<?php
include '../config/database.php';

$result = mysqli_query($conn,
"SELECT * FROM guards");
?>

<table>
<?php while($g = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $g['guard_name']; ?></td>
<td><?php echo $g['contact_number']; ?></td>
</tr>
<?php } ?>
</table>