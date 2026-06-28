<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    
include '../auth/check_role.php';
requireRole('procurement');

}

include '../config/database.php';
include 'activity.php';

$result = mysqli_query($conn,
"SELECT * FROM appointments
WHERE status IN ('pending','arrived','departed')
ORDER BY visit_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<title>Appointments</title>
</head>

<body class="bg-slate-950 text-white">

<div class="max-w-7xl mx-auto p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold">Appointments</h1>
            <p class="text-slate-400 text-sm mt-1">
                Visitor scheduling and status tracking
            </p>
        </div>

        <div class="flex gap-3">

            <a href="dashboard.php"
               class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 transition">
                ← Back
            </a>

            <a href="add_appointment.php"
               class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 transition">
                + Add Appointment
            </a>

        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-slate-800 text-slate-300">
                <tr>
                    <th class="p-4 text-left">Visitor</th>
                    <th class="p-4 text-left">Company</th>
                    <th class="p-4 text-left">Expected Time</th>
                    <th class="p-4 text-left">Date</th>
                    <th class="p-4 text-left">Type</th>
                    <th class="p-4 text-left">LOI</th>
                    <th class="p-4 text-left">Status</th>
                    <th class="p-4 text-left">Actions</th>
                </tr>
            </thead>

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
                        <?php echo $row['expected_time']; ?>
                    </td>

                    <td class="p-4 text-slate-300">
                        <?php echo $row['visit_date']; ?>
                    </td>

                    <td class="p-4">
                        <span class="px-2 py-1 rounded-lg bg-slate-800 text-xs">
                            <?php echo $row['visit_type']; ?>
                        </span>
                    </td>

                    <td class="p-4 text-slate-300">
                        <?php echo $row['loi_required']; ?>
                    </td>

                    <!-- STATUS BADGE -->
                    <td class="p-4">
                        <?php if($row['status'] == 'arrived'){ ?>
                            <span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400 border border-green-500/30">
                                Arrived
                            </span>
                        <?php } elseif($row['status'] == 'departed'){ ?>
                            <span class="px-3 py-1 rounded-full text-xs bg-red-500/20 text-red-400 border border-red-500/30">
                                Departed
                            </span>
                        <?php } else { ?>
                            <span class="px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
                                Pending
                            </span>
                        <?php } ?>
                    </td>

                    <!-- ACTIONS -->
                    <td class="p-4">
                        <div class="flex gap-2 flex-wrap">

                            <a href="edit_appointment.php?id=<?php echo $row['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-blue-500 hover:bg-blue-600 transition">
                                Edit
                            </a>

                            <a href="delete_appointment.php?id=<?php echo $row['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-red-500 hover:bg-red-600 transition"
                               onclick="return confirm('Delete this appointment?')">
                                Delete
                            </a>

                        </div>
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>