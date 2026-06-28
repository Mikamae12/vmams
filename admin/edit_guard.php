<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$id = $_GET['id'];

$guard = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM guards WHERE id=$id")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Guard</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-950 text-white">

<div class="max-w-3xl mx-auto mt-10 px-4">

    <!-- BACK -->
    <a href="guards.php"
       class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 transition px-4 py-2 rounded-xl text-sm mb-6">
        ← Back to Guards
    </a>

    <!-- CARD -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl shadow-xl p-8">

        <h2 class="text-3xl font-bold mb-2">
            Edit Guard
        </h2>

        <p class="text-slate-400 text-sm mb-6">
            Update guard information
        </p>

        <form action="update_guard.php" method="POST" class="space-y-5">

            <!-- ID (hidden) -->
            <input type="hidden"
                   name="id"
                   value="<?php echo $guard['id']; ?>">

            <!-- INPUT -->
            <input type="text"
                   name="guard_name"
                   value="<?php echo $guard['guard_name']; ?>"
                   class="w-full bg-slate-800 border border-slate-700 p-3 rounded-xl focus:outline-none focus:border-blue-500">

            <!-- ACTIONS -->
            <div class="flex gap-3 pt-4">

                <button class="flex-1 bg-blue-500 hover:bg-blue-600 transition text-white font-semibold py-3 rounded-xl">
                    Update Guard
                </button>

                <a href="guards.php"
                   class="flex-1 text-center bg-slate-800 hover:bg-slate-700 transition py-3 rounded-xl">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>