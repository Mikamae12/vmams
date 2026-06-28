<!DOCTYPE html>
<html>
<head>
    <title>VMAMS - Login Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 flex items-center justify-center overflow-hidden">

<!-- Background Blur Effects -->
<div class="absolute top-0 left-0 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>
<div class="absolute bottom-0 right-0 w-96 h-96 bg-green-500/20 rounded-full blur-3xl"></div>

<div class="relative z-10 w-full max-w-5xl px-6">

    <!-- HEADER -->
    <div class="text-center mb-12">

        <h1 class="text-6xl font-bold text-white mb-4">
            VMAMS
        </h1>

        <p class="text-slate-300 text-xl">
            Visitor Monitoring & Appointment Management System
        </p>

        <p class="text-slate-500 mt-2">
            Secure Visitor Tracking Platform
        </p>

    </div>

    <!-- PORTAL CARDS -->
    <div class="grid md:grid-cols-3 gap-8">

        <!-- GUARD -->
        <a href="guard/guard_login.php"
           class="group bg-white/10 backdrop-blur-lg border border-white/10 rounded-3xl p-8 hover:scale-105 hover:border-green-400 transition duration-300">

            
           <img src="images/security.png" class="w-32 h-32 mx-auto mb-4">

            <h2 class="text-2xl font-bold text-white mb-2">
                Guard Portal
            </h2>

            <p class="text-slate-300 text-sm">
               
            </p>

            <div class="mt-6 text-green-400 font-semibold">
                Enter Portal →
            </div>

        </a>

        <!-- PROCUREMENT -->
        <a href="procurement/login.php"
           class="group bg-white/10 backdrop-blur-lg border border-white/10 rounded-3xl p-8 hover:scale-105 hover:border-blue-400 transition duration-300">

           <img src="images/proc.png" class="w-32 h-32 mx-auto mb-4">

            <h2 class="text-2xl font-bold text-white mb-2">
                Procurement
            </h2>

            <p class="text-slate-300 text-sm">
           
            </p>

            <div class="mt-6 text-blue-400 font-semibold">
                Enter Portal →
            </div>

        </a>

        <!-- ADMIN -->
        <a href="admin/login.php"
           class="group bg-white/10 backdrop-blur-lg border border-white/10 rounded-3xl p-8 hover:scale-105 hover:border-red-400 transition duration-300">

           <img src="images/system.png" class="w-32 h-32 mx-auto mb-4">

            <h2 class="text-2xl font-bold text-white mb-2">
                Administrator
            </h2>

            <p class="text-slate-300 text-sm">
               
            </p>

            <div class="mt-6 text-red-400 font-semibold">
                Enter Portal →
            </div>

        </a>

    </div>

    <!-- FOOTER -->
    <div class="text-center mt-12 text-slate-500 text-sm">

        © <?php echo date('Y'); ?> VMAMS • Visitor Monitoring &
        Appointment Management System

    </div>

</div>

</body>
</html>