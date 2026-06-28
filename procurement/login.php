<?php
session_start();
include '../config/database.php';

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username' AND role='procurement'");

    $row = mysqli_fetch_assoc($result);

    if($row && password_verify($password, $row['password'])){

        $_SESSION['role'] = 'procurement';
        $_SESSION['user_id'] = $row['id'];

        header("Location: ../auth/redirect.php");
        exit();

    } else {
        $error = "Invalid procurement credentials";
    }
}
?>

<<!DOCTYPE html>
<html>
<head>
<title>Procurement Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-screen overflow-hidden bg-[#0B1220]">

<!-- BACKGROUND -->
<div class="absolute inset-0">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,#1d4ed8_0%,transparent_40%)] opacity-30"></div>
    <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.05)_1px,transparent_1px)] bg-[size:60px_60px] opacity-20"></div>
</div>

<div class="relative h-full flex">

    <!-- LEFT PANEL -->
    <div class="hidden md:flex w-1/2 flex-col justify-center px-20 text-white">

        <div class="space-y-6">
            <div class="text-sm tracking-widest text-blue-300 uppercase">
                Procurement Appointment Schedule
            </div>

            <h1 class="text-5xl font-bold leading-tight">
                Timely. Accurate.
                <span class="text-blue-400">Easy  Workflow.</span>
            </h1>

            <p class="text-white/60 text-lg leading-relaxed">
                Make an appointments schedule.
            </p>

            <div class="flex gap-3 pt-4">
                <div class="px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm">
                    Role-based access
                </div>
                <div class="px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm">
                    Secure authentication
                </div>
            </div>
        </div>

    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full md:w-1/2 flex items-center justify-center">

        <div class="w-[420px]">

            <div class="backdrop-blur-2xl bg-white/5 border border-white/10 shadow-2xl rounded-3xl p-10 text-white">

                <div class="mb-8 text-center">
                    <h2 class="text-2xl font-semibold">Welcome back, Associate!</h2>
                    <p class="text-white/50 text-sm mt-1">Login to continue</p>
                </div>

                <?php if($error){ ?>
                    <div class="mb-4 bg-red-500/10 border border-red-400/30 text-red-200 text-sm p-3 rounded-xl text-center">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form method="POST" class="space-y-4">

                    <div>
                        <label class="text-xs text-white/60">Username</label>
                        <input name="username" placeholder="Enter your username"
                        class="mt-1 w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500/60">
                    </div>

                    <div>
                        <label class="text-xs text-white/60">Password</label>
                        <input type="password" name="password" placeholder="Enter your password"
                        class="mt-1 w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500/60">
                    </div>

                    <button name="login"
                    class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-500 hover:opacity-90 transition font-semibold shadow-lg shadow-blue-500/20">
                        Login
                    </button>

                    <a href="../index.php"
   class="block text-center mt-4 text-sm text-white/50 hover:text-white transition">
    ← Back to Home
</a>

                </form>

                <div class="text-center text-xs text-white/40 mt-6">
                    Protected procurement access portal
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>