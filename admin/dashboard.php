<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

/* AUTO OFFLINE CHECK */
mysqli_query($conn,
"UPDATE users
SET status='offline'
WHERE last_activity < NOW() - INTERVAL 4 HOUR");


/* Total Procurement Users */
$userQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users WHERE role='procurement'"
);
$totalUsers = mysqli_fetch_assoc($userQuery)['total'];

/* Total Guards */
$guardQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM guards"
);
$totalGuards = mysqli_fetch_assoc($guardQuery)['total'];

/* Today's Visitors */
$todayQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM appointments
WHERE visit_date = CURDATE()
AND status IN ('pending','arrived','departed')");

$todayVisitors = mysqli_fetch_assoc($todayQuery)['total'];

/* Arrived Visitors */
$arrivedQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM appointments
     WHERE status='arrived'"
);
$arrivedVisitors = mysqli_fetch_assoc($arrivedQuery)['total'];

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen bg-[#070B14] text-white">

<div class="flex min-h-screen">

<!-- BACKGROUND GLOW -->
<div class="fixed inset-0 pointer-events-none">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-red-500/20 blur-[120px]"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-500/20 blur-[120px]"></div>
</div>

<!-- SIDEBAR -->
<aside class="w-64 relative z-10 backdrop-blur-xl bg-white/5 border-r border-white/10 p-6">

    <!-- TOP BRAND -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold tracking-wide">VMAMS</h2>
        <p class="text-xs text-white/40 mt-1">Administrator Panel</p>
    </div>

    <!-- NAV -->
    <nav class="space-y-1 text-sm">

        <p class="text-[11px] text-white/30 uppercase tracking-widest mb-2">
           
        </p>

        <!-- ACTIVE -->
        <a href="dashboard.php"
           class="relative flex items-center gap-2 px-4 py-3 rounded-xl bg-white/10 border border-white/10 overflow-hidden">
    <img src="../images/pink.png" class="w-6 h-6 object-contain">

    <span>Dashboard</span>
</a>
        <a href="users.php"
           class="flex items-center gap-2 px-4 py-3 rounded-xl hover:bg-white/5 transition">
            <img src="../images/users.png" class="w-6 h-6 object-contain">

    <span>Manage Users</span>
</a>

        <a href="guards.php"
           class="flex items-center gap-2 px-4 py-3 rounded-xl hover:bg-white/5 transition">
            <img src="../images/guards..png" class="w-6 h-6 object-contain">

    <span>Manage Guards</span>
</a>

        <a href="masterlist.php"
           class="flex items-center gap-2 px-4 py-3 rounded-xl hover:bg-white/5 transition">
            <img src="../images/masterad.png" class="w-6 h-6 object-contain">

    <span>Masterlist</span>
</a>

        <a href="archive.php"
           class="flex items-center gap-2 px-4 py-3 rounded-xl hover:bg-white/5 transition">
           <img src="../images/archive.png" class="w-6 h-6 object-contain">

    <span>Archive Logs</span>
</a>

        <!-- DIVIDER -->
        <div class="my-6 border-t border-white/10"></div>

        <p class="text-[11px] text-white/30 uppercase tracking-widest mb-2">
            System
        </p>

        <a href="logout.php"
           class="flex items-center gap-2 px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 transition">
            🚪 Logout
        </a>

    </nav>

</aside>

<!-- MAIN -->
<main class="flex-1 p-10 relative z-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-4xl font-bold">
            Welcome, <?php echo $_SESSION['admin_name']; ?>
        </h1>
        <p class="text-white/40 text-sm mt-2">
            Visitor Monitoring & Appointment Analytics Dashboard
        </p>
    </div>

    <!-- ANALYTICS GRID -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- WIDGET 1: USERS -->
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 hover:scale-[1.01] transition">

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm text-white/60">Procurement Users</h3>
            <span class="text-xs text-blue-400">Live</span>
        </div>

        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-4xl font-bold text-blue-400">
                    <?php echo $totalUsers; ?>
                </h2>
                <p class="text-xs text-white/40 mt-1">Active procurement accounts</p>
            </div>

            <div class="w-24 h-10 bg-blue-500/10 rounded-lg flex items-end gap-1 p-2">
                <div class="w-1 bg-blue-400 h-2"></div>
                <div class="w-1 bg-blue-400 h-4"></div>
                <div class="w-1 bg-blue-400 h-6"></div>
                <div class="w-1 bg-blue-400 h-3"></div>
                <div class="w-1 bg-blue-400 h-5"></div>
            </div>
        </div>

    </div>

    <!-- WIDGET 2: GUARDS -->
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 hover:scale-[1.01] transition">

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm text-white/60">Guards</h3>
            <span class="text-xs text-emerald-400">Active</span>
        </div>

        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-4xl font-bold text-emerald-400">
                    <?php echo $totalGuards; ?>
                </h2>
                <p class="text-xs text-white/40 mt-1">Security personnel registered</p>
            </div>

            <div class="w-24 h-10 bg-emerald-500/10 rounded-lg flex items-end gap-1 p-2">
                <div class="w-1 bg-emerald-400 h-3"></div>
                <div class="w-1 bg-emerald-400 h-5"></div>
                <div class="w-1 bg-emerald-400 h-2"></div>
                <div class="w-1 bg-emerald-400 h-6"></div>
                <div class="w-1 bg-emerald-400 h-4"></div>
            </div>
        </div>

    </div>

    <!-- WIDGET 3: TODAY VISITORS (FULL WIDTH) -->
    <div class="lg:col-span-2 backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 hover:scale-[1.01] transition">

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm text-white/60">Today's Visitor Activity</h3>
            <span class="text-xs text-yellow-400">Realtime</span>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">

            <div>
                <h2 class="text-5xl font-bold text-yellow-400">
                    <?php echo $todayVisitors; ?>
                </h2>
                <p class="text-xs text-white/40 mt-2">
                    Total appointments scheduled for today
                </p>
            </div>

            <!-- mini timeline -->
            <div class="flex items-end gap-2 h-20">
                <div class="w-2 bg-yellow-400/20 h-10 rounded"></div>
                <div class="w-2 bg-yellow-400/40 h-14 rounded"></div>
                <div class="w-2 bg-yellow-400/60 h-8 rounded"></div>
                <div class="w-2 bg-yellow-400/80 h-16 rounded"></div>
                <div class="w-2 bg-yellow-400 h-12 rounded"></div>
                <div class="w-2 bg-yellow-400/50 h-10 rounded"></div>
                <div class="w-2 bg-yellow-400/70 h-14 rounded"></div>
            </div>

        </div>

    </div>

    <!-- WIDGET 4: ARRIVED -->
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 hover:scale-[1.01] transition">

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm text-white/60">Arrived Visitors</h3>
            <span class="text-xs text-red-400">Status</span>
        </div>

        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-4xl font-bold text-red-400">
                    <?php echo $arrivedVisitors; ?>
                </h2>
                <p class="text-xs text-white/40 mt-1">Currently checked-in</p>
            </div>

            <div class="relative w-24 h-10 bg-red-500/10 rounded-lg overflow-hidden">
                <div class="absolute inset-0 flex items-end gap-1 p-2">
                    <div class="w-1 bg-red-400 h-3"></div>
                    <div class="w-1 bg-red-400 h-6"></div>
                    <div class="w-1 bg-red-400 h-4"></div>
                    <div class="w-1 bg-red-400 h-2"></div>
                    <div class="w-1 bg-red-400 h-5"></div>
                </div>
            </div>

        </div>

    </div>

</div>

</main>

</div>

</body>
</html>