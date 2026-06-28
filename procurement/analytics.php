<?php
include '../config/database.php';

$start = date('Y-m-d', strtotime('monday this week'));

$result = mysqli_query($conn,
"SELECT visit_date, COUNT(*) as total
FROM appointments
WHERE visit_date >= '$start'
GROUP BY visit_date
ORDER BY visit_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-8">

<h1 class="text-2xl font-bold mb-4">
Weekly Analytics
</h1>

<table class="w-full bg-white">

<tr class="bg-slate-800 text-white">
<th class="p-2">Date</th>
<th class="p-2">Total Appointments</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr class="border">
<td class="p-2"><?php echo $row['visit_date']; ?></td>
<td class="p-2"><?php echo $row['total']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>