<?php
session_start();
include '../config/database.php';
include '../auth/check_role.php';
requireRole('procurement');
include '../includes/procurement_layout.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'procurement'){
    header("Location: ../index.php");
    exit();
}

/* COUNTERS */
$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS c
FROM appointments
WHERE status IN ('pending','arrived','departed')"));

$today = date('Y-m-d');

$todayCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS c
FROM appointments
WHERE visit_date = CURDATE()
AND status IN ('pending','arrived','departed')"));

$arrived = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS c
FROM appointments
WHERE status='arrived'
AND visit_date='$today'"));

$departed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS c
FROM appointments
WHERE status='departed'
AND visit_date='$today'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Procurement Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-white">

<!-- BACKGROUND GLOW -->
<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-500/10 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/10 blur-3xl rounded-full"></div>
</div>

<div class="max-w-7xl mx-auto p-8 space-y-10">

    <!-- HEADER -->
    <div>
        <h1 class="text-4xl font-bold tracking-tight">
            Procurement Dashboard
        </h1>

        <div class="flex items-center gap-2 mt-2">
            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
            <p class="text-slate-400 text-sm">
                Real-time Visitor Monitoring System
            </p>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- TOTAL -->
        <div class="backdrop-blur-xl bg-slate-800/30 border border-slate-700/40 
        rounded-3xl p-6 shadow-xl transition duration-300 
        hover:scale-[1.02] hover:shadow-[0_0_25px_rgba(59,130,246,0.15)]">

            <div class="flex items-center justify-between">
                <p class="text-slate-400 text-sm uppercase tracking-wide">
                    Total Appointments
                </p>
                <span class="text-blue-400">📊</span>
            </div>

            <h2 class="text-4xl font-bold mt-4">
                <?php echo $total['c']; ?>
            </h2>
        </div>

        <!-- TODAY -->
        <div class="backdrop-blur-xl bg-slate-800/30 border border-slate-700/40 
        rounded-3xl p-6 shadow-xl transition duration-300 
        hover:scale-[1.02] hover:shadow-[0_0_25px_rgba(34,211,238,0.15)]">

            <div class="flex items-center justify-between">
                <p class="text-slate-400 text-sm uppercase tracking-wide">
                    Today's Visits
                </p>
                <span class="text-cyan-400">📅</span>
            </div>

            <h2 class="text-4xl font-bold mt-4 text-cyan-400">
                <?php echo $todayCount['c']; ?>
            </h2>
        </div>

        <!-- ARRIVED -->
        <div class="backdrop-blur-xl bg-slate-800/30 border border-slate-700/40 
        rounded-3xl p-6 shadow-xl transition duration-300 
        hover:scale-[1.02] hover:shadow-[0_0_25px_rgba(16,185,129,0.15)]">

            <div class="flex items-center justify-between">
                <p class="text-slate-400 text-sm uppercase tracking-wide">
                    Arrived
                </p>
                <span class="text-emerald-400">✅</span>
            </div>

            <h2 class="text-4xl font-bold mt-4 text-emerald-400">
                <?php echo $arrived['c']; ?>
            </h2>
        </div>

        <!-- DEPARTED -->
        <div class="backdrop-blur-xl bg-slate-800/30 border border-slate-700/40 
        rounded-3xl p-6 shadow-xl transition duration-300 
        hover:scale-[1.02] hover:shadow-[0_0_25px_rgba(245,158,11,0.15)]">

            <div class="flex items-center justify-between">
                <p class="text-slate-400 text-sm uppercase tracking-wide">
                    Departed
                </p>
                <span class="text-amber-400">🚪</span>
            </div>

            <h2 class="text-4xl font-bold mt-4 text-amber-400">
                <?php echo $departed['c']; ?>
            </h2>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div>
        <h2 class="text-xl font-semibold mb-5">
            Quick Actions
        </h2>

        <div class="grid md:grid-cols-3 gap-6">

            <a href="add_appointment.php"
               class="group backdrop-blur-xl bg-slate-800/30 border border-slate-700/40 
               rounded-3xl p-6 transition duration-300 
               hover:bg-slate-700/30 hover:scale-[1.02]
               hover:shadow-[0_0_25px_rgba(59,130,246,0.15)]">

                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">Create Appointment</h3>
                    <span class="text-blue-400 group-hover:translate-x-1 transition">→</span>
                </div>

                <p class="text-slate-400 text-sm mt-2">
                    Schedule a new visitor appointment.
                </p>

            </a>

            <a href="appointments.php"
               class="group backdrop-blur-xl bg-slate-800/30 border border-slate-700/40 
               rounded-3xl p-6 transition duration-300 
               hover:bg-slate-700/30 hover:scale-[1.02]
               hover:shadow-[0_0_25px_rgba(34,211,238,0.15)]">

                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">Manage Appointments</h3>
                    <span class="text-cyan-400 group-hover:translate-x-1 transition">→</span>
                </div>

                <p class="text-slate-400 text-sm mt-2">
                    Edit and update visitor schedules.
                </p>

            </a>

            <a href="masterlist.php"
               class="group backdrop-blur-xl bg-slate-800/30 border border-slate-700/40 
               rounded-3xl p-6 transition duration-300 
               hover:bg-slate-700/30 hover:scale-[1.02]
               hover:shadow-[0_0_25px_rgba(245,158,11,0.15)]">

                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">Visitor Logs</h3>
                    <span class="text-amber-400 group-hover:translate-x-1 transition">→</span>
                </div>

                <p class="text-slate-400 text-sm mt-2">
                    Monitor arrivals and departures.
                </p>

            </a>

        </div>
    </div>

</div>

</body>
</html>