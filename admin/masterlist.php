<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

/* ALL APPOINTMENTS */
$result = mysqli_query($conn,
"SELECT appointments.*, guards.guard_name
FROM appointments
LEFT JOIN guards ON appointments.guard_id = guards.id
WHERE appointments.status IN ('pending','arrived','departed')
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
            <h1 class="text-3xl font-bold">Masterlist</h1>
            <p class="text-slate-400 text-sm mt-1">
                Audit trail of all visitor appointments
            </p>
        </div>

        <div class="flex gap-3">

            <a href="dashboard.php"
               class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 transition">
                ← Back
            </a>

            <a href="export_masterlist.php"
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
                    <th class="p-4 text-left">Type</th>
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

                    <td class="p-4 text-slate-400">
                        <?php echo $row['visit_date']; ?>
                    </td>

                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs bg-slate-700 text-slate-200 border border-slate-600">
                            <?php echo ucfirst($row['visit_type']); ?>
                        </span>
                    </td>

                    <td class="p-4">

                        <?php if($row['status'] == 'arrived'){ ?>
                            <span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400 border border-green-500/30">
                                Arrived
                            </span>

                        <?php } elseif($row['status'] == 'departed'){ ?>
                            <span class="px-3 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                Departed
                            </span>

                        <?php } else { ?>
                            <span class="px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
                                Pending
                            </span>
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