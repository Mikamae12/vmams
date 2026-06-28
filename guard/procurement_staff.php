<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'guard'){
    header("Location: ../index.php");
    exit();
}

$result = mysqli_query($conn,
"SELECT id, fullname, username, contact_number, status
FROM users
WHERE role='procurement'
ORDER BY fullname ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Procurement Staff Directory</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-sky-100 via-blue-100 to-indigo-100 text-slate-800">

<div class="p-6">

    <!-- HEADER -->
    <div class="bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-6 mb-6 shadow-xl">

        <div class="flex justify-between items-center">

            <div>
                <h1 class="text-3xl font-bold">Procurement Staff Local: 204/205</h1>
                <p class="text-slate-600 text-sm mt-1">
                    Contact directory
                </p>
            </div>

            <a href="monitor.php"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl">
                ← Back
            </a>

        </div>

    </div>

    <!-- CARDS -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="bg-white/70 backdrop-blur-xl border border-white/40 rounded-2xl p-6 shadow-lg hover:scale-[1.02] transition">

            <div class="w-12 h-12 rounded-xl bg-blue-500 text-white flex items-center justify-center font-bold mb-4">
                <?php echo strtoupper(substr($row['fullname'],0,1)); ?>
            </div>

            <h2 class="font-semibold text-lg">
                <?php echo $row['fullname']; ?>
            </h2>

            <p class="text-sm text-slate-500">
                @<?php echo $row['username']; ?>
            </p>

            <div class="mt-4 text-blue-600 font-mono text-sm">
                <?php echo $row['contact_number'] ?: 'N/A'; ?>
            </div>

        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>