<?php $page = basename($_SERVER['PHP_SELF']); ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'procurement'){
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Procurement Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-white">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
<aside class="w-72 m-4 rounded-2xl bg-white/5 backdrop-blur-xl border border-white/10 
shadow-2xl shadow-blue-500/10 relative overflow-hidden hover:scale-[1.01] transition duration-300">
    
   <!-- floating glow effect -->
<div class="absolute -top-20 -right-20 w-72 h-72 bg-blue-500/20 blur-3xl rounded-full"></div>
<div class="absolute bottom-0 -left-20 w-72 h-72 bg-cyan-500/10 blur-3xl rounded-full"></div>

 <div class="relative z-10">

    <!-- BRAND -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold">Procurement</h2>
        <p class="text-xs text-slate-400 mt-1">Control Panel</p>
    </div>

    <!-- NAV -->
    <nav class="space-y-2 flex-1">

      <a href="dashboard.php"
   class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-blue-900/30 transition">

    <img src="../images/dash.png" class="w-6 h-6 object-contain">

    <span>Dashboard</span>
</a>

        <a href="appointments.php"
            class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-blue-900/30 transition">

    <img src="../images/appointments.png" class="w-6 h-6 object-contain">

    <span>Appointments</span>
</a>

        <a href="masterlist.php"
           class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-blue-900/30 transition">

    <img src="../images/masterlist.png" class="w-6 h-6 object-contain">

    <span>Masterlist</span>
</a>

        <hr class="border-slate-700 my-4">

        <a href="../auth/logout.php"
           class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-blue-900/30 transition">

    <img src="../images/logout.png" class="w-6 h-6 object-contain">

    <span>Logout</span>
</a>

    </nav>

</nav>

</aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800">

        <!-- Dashboard content starts here -->