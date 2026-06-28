<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

/* FETCH CANCELLED (DELETED BY PROCUREMENT) */
$result = mysqli_query($conn,
"SELECT * FROM appointments 
WHERE status='cancelled'
ORDER BY visit_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Archive Logs</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070B14] text-white">

<!-- BACKGROUND GLOW -->
<div class="fixed inset-0 pointer-events-none">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-red-500/20 blur-[120px]"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-500/10 blur-[120px]"></div>
</div>

<div class="relative max-w-6xl mx-auto p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-start mb-8">

        <div>
            <h1 class="text-4xl font-bold">Archive Logs</h1>
            <p class="text-white/40 text-sm mt-2">
                Cancelled / deleted appointments history
            </p>
        </div>

        <div class="flex gap-3">

            <a href="dashboard.php"
               class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                ← Back
            </a>

            <a href="delete_all_archive.php"
               onclick="return confirm('This will permanently delete ALL cancelled records. Continue?')"
               class="px-4 py-2 rounded-xl bg-red-500/90 hover:bg-red-500 transition shadow-lg shadow-red-500/20">
                Delete All
            </a>

        </div>

    </div>

    <!-- TABLE -->
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-2xl">

        <table class="w-full text-sm">

            <!-- HEADER -->
            <thead class="bg-white/5 text-white/60 uppercase text-xs tracking-wider">
                <tr>
                    <th class="p-4 text-left">Visitor</th>
                    <th class="p-4 text-left">Date</th>
                    <th class="p-4 text-left">Type</th>
                    <th class="p-4 text-left">Status</th>
                    <th class="p-4 text-left">Actions</th>
                </tr>
            </thead>

            <!-- ROWS -->
            <tbody class="divide-y divide-white/10">

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <tr class="hover:bg-white/5 transition">

                    <td class="p-4 font-medium">
                        <?php echo $row['visitor_name']; ?>
                    </td>

                    <td class="p-4 text-white/60">
                        <?php echo $row['visit_date']; ?>
                    </td>

                    <td class="p-4 text-white/60">
                        <?php echo $row['visit_type']; ?>
                    </td>

                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs bg-red-500/10 text-red-300 border border-red-500/30">
                            Cancelled
                        </span>
                    </td>

                    <td class="p-4">

                        <div class="flex gap-2">

                            <a href="restore.php?id=<?php echo $row['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-green-500/20 text-green-300 border border-green-500/30 hover:bg-green-500/30 transition text-xs">
                                Restore
                            </a>

                            <a href="permanent_delete.php?id=<?php echo $row['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-red-500/20 text-red-300 border border-red-500/30 hover:bg-red-500/30 transition text-xs"
                               onclick="return confirm('Permanently delete this appointment?')">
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