<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

/* ONLY DELETED (if you use status = deleted) */
$result = mysqli_query($conn,
"SELECT * FROM appointments WHERE status='deleted' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Deleted Records</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-6">

    <div class="flex justify-between mb-4">

        <h1 class="text-3xl font-bold">Deleted Records</h1>

        <a href="dashboard.php" class="bg-gray-600 text-white px-4 py-2 rounded">
            Back
        </a>

    </div>

    <table class="w-full bg-white shadow rounded">

        <thead class="bg-red-700 text-white">
            <tr>
                <th class="p-2">Visitor</th>
                <th class="p-2">Company</th>
                <th class="p-2">Date</th>
                <th class="p-2">Status</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr class="border-b">
                <td class="p-2"><?php echo $row['visitor_name']; ?></td>
                <td class="p-2"><?php echo $row['company']; ?></td>
                <td class="p-2"><?php echo $row['visit_date']; ?></td>
                <td class="p-2"><?php echo $row['status']; ?></td>
            </tr>
        <?php } ?>
        </tbody>

    </table>

</div>

</body>
</html>