<?php
session_start();



include '../auth/check_role.php';
requireRole('procurement');

include '../config/database.php';
include 'activity.php';

$week = date('Y-m-d', strtotime('-7 days'));
$result = mysqli_query($conn,
"SELECT appointments.*, guards.guard_name
FROM appointments
LEFT JOIN guards ON appointments.guard_id = guards.id
WHERE visit_date >= '$week'
AND appointments.status IN ('pending','arrived','departed')
ORDER BY visit_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Masterlist</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-white">

<div class="max-w-7xl mx-auto p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold tracking-tight">
                Weekly Masterlist
            </h1>
            <p class="text-slate-400 text-sm mt-1">
                Audit log of all visitor activity (7 days)
            </p>
        </div>

        <div class="flex gap-3">

            <a href="dashboard.php"
               class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 transition">
               ← Back
            </a>

            <a href="export_excel.php"
               class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 transition">
               Export Excel
            </a>

        </div>
    </div>

    <!-- TABLE WRAPPER -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">

        <table class="w-full text-sm">

            <!-- HEADER -->
            <thead class="bg-slate-800 text-slate-300">
                <tr>
                    <th class="p-4 text-left">Visitor</th>
                    <th class="p-4 text-left">Company</th>
                    <th class="p-4 text-left">Date</th>
                    <th class="p-4 text-left">Arrival</th>
                    <th class="p-4 text-left">Departure</th>
                    <th class="p-4 text-left">Type</th>
                    <th class="p-4 text-left">LOI</th>
                    <th class="p-4 text-left">Guard</th>
                    <th class="p-4 text-left">Status</th>
                </tr>
            </thead>

            <!-- BODY -->
            <tbody class="divide-y divide-slate-800">

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <tr class="hover:bg-slate-800/40 transition">

                    <td class="p-4 font-medium">
                        <?php echo $row['visitor_name']; ?>
                    </td>

                    <td class="p-4 text-slate-300">
                        <?php echo $row['company']; ?>
                    </td>

                    <td class="p-4 text-slate-300">
                        <?php echo $row['visit_date']; ?>
                    </td>

                    <td class="p-4 text-emerald-400">
                        <?php echo $row['arrival_time'] ?? '-'; ?>
                    </td>

                    <td class="p-4 text-red-400">
                        <?php echo $row['departure_time'] ?? '-'; ?>
                    </td>

                    <td class="p-4">
                        <span class="px-2 py-1 rounded-lg bg-slate-800 text-xs">
                            <?php echo $row['visit_type']; ?>
                        </span>
                    </td>

                    <td class="p-4">
                        <?php echo $row['loi_required']; ?>
                    </td>

                    <td class="p-4 text-slate-300">
                        <?php echo $row['guard_name'] ?? 'Not Assigned'; ?>
                    </td>

                    <td class="p-4">
                        <?php if($row['status'] == 'arrived'){ ?>
                            <span class="text-emerald-400 font-semibold">Arrived</span>
                        <?php } elseif($row['status'] == 'departed'){ ?>
                            <span class="text-red-400 font-semibold">Departed</span>
                        <?php } else { ?>
                            <span class="text-yellow-400 font-semibold">Pending</span>
                        <?php } ?>
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>