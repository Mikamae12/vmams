<?php
session_start();

if(!isset($_SESSION['guard_access'])){
    header("Location: guard_login.php");
    exit();
}

include '../config/database.php';

$result = mysqli_query($conn, "SELECT * FROM guards ORDER BY guard_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Select Guard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-sky-100 via-blue-100 to-indigo-100 flex items-center justify-center">

<!-- Background Glow -->
<div class="absolute inset-0 overflow-hidden pointer-events-none">

    <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-400/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-cyan-400/20 rounded-full blur-3xl"></div>

</div>

<!-- CARD -->
<div class="relative z-10 w-full max-w-md px-6">

    <div class="bg-white/70 backdrop-blur-xl border border-white/40 shadow-2xl rounded-3xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white p-8 text-center">

            <div class="text-6xl mb-3">👮</div>

            <h1 class="text-3xl font-bold">Guard Station</h1>

            <p class="text-white/80 mt-2 text-sm">
                Visitor Monitoring System
            </p>

        </div>

        <!-- FORM -->
        <div class="p-8">

            <form action="set_guard_session.php" method="POST">

                <label class="block font-semibold text-slate-700 mb-2">
                    Select Guard
                </label>

                <select
                    name="guard_id"
                    required
                    class="w-full border border-slate-300 rounded-xl p-4 text-lg mb-6 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 outline-none">

                    <option value="">Choose Guard Name</option>

                    <?php while($g = mysqli_fetch_assoc($result)){ ?>
                        <option value="<?php echo $g['id']; ?>">
                            <?php echo $g['guard_name']; ?>
                        </option>
                    <?php } ?>

                </select>

                <button
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold text-lg py-4 rounded-xl transition shadow-md">

                    Continue
                </button>

            </form>

            <a href="../index.php"
               class="block mt-4 text-center bg-slate-200 hover:bg-slate-300 text-slate-700 py-3 rounded-xl transition">

                Back
            </a>

        </div>

    </div>

</div>

</body>
</html>