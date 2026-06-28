<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$id = $_GET['id'];

$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM users WHERE id=$id"
    )
);

if(!$user){
    die("User not found");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-white">

<div class="max-w-3xl mx-auto mt-10 px-4">

    <!-- BACK -->
    <a href="users.php"
       class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 transition px-4 py-2 rounded-xl text-sm mb-6">
        ← Back to Users
    </a>

    <!-- CARD -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl shadow-xl p-8">

        <h2 class="text-3xl font-bold mb-2">
            Reset Password
        </h2>

        <p class="text-slate-400 text-sm mb-6">
            Set a new password for this user account
        </p>

        <!-- USER INFO -->
        <div class="mb-6 p-4 bg-slate-800/40 border border-slate-700 rounded-xl">
            <p class="text-sm text-slate-400">User</p>
            <p class="text-lg font-semibold">
                <?php echo $user['fullname']; ?>
            </p>
        </div>

        <form action="update_password.php" method="POST" class="space-y-5">

            <input type="hidden"
                   name="id"
                   value="<?php echo $user['id']; ?>">

            <!-- NEW PASSWORD -->
            <div>
                <label class="text-sm text-slate-400">New Password</label>
                <input type="password"
                       name="password"
                       placeholder="Enter new password"
                       required
                       class="w-full mt-1 bg-slate-800 border border-slate-700 p-3 rounded-xl focus:outline-none focus:border-blue-500">
            </div>

            <!-- CONFIRM PASSWORD -->
            <div>
                <label class="text-sm text-slate-400">Confirm Password</label>
                <input type="password"
                       name="confirm_password"
                       placeholder="Confirm new password"
                       required
                       class="w-full mt-1 bg-slate-800 border border-slate-700 p-3 rounded-xl focus:outline-none focus:border-blue-500">
            </div>

            <!-- ACTIONS -->
            <div class="flex gap-3 pt-4">

                <button class="flex-1 bg-blue-500 hover:bg-blue-600 transition text-white font-semibold py-3 rounded-xl">
                    Update Password
                </button>

                <a href="users.php"
                   class="flex-1 text-center bg-slate-800 hover:bg-slate-700 transition py-3 rounded-xl">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>