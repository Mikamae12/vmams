<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

/* GET ALL PROCUREMENT USERS */
$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE role='procurement' ORDER BY id DESC"
);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Users</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="min-h-screen bg-[#070B14] text-white">

<!-- BACKGROUND GLOW -->
<div class="fixed inset-0 pointer-events-none">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-500/20 blur-[120px]"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-emerald-500/10 blur-[120px]"></div>
</div>

<div class="relative max-w-7xl mx-auto p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-4xl font-bold">Procurement Users</h1>
            <p class="text-white/40 text-sm mt-2">
                Manage staff accounts and access credentials
            </p>
        </div>

        <div class="flex gap-3">

            <a href="dashboard.php"
               class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                ← Back
            </a>

            <a href="add_user.php"
               class="px-4 py-2 rounded-xl bg-emerald-500/90 hover:bg-emerald-500 transition shadow-lg shadow-emerald-500/20">
                + Add User
            </a>

        </div>

    </div>

    <!-- TABLE CONTAINER -->
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-2xl">

        <table class="w-full text-sm">

            <!-- HEADER -->
            <thead class="bg-white/5 text-white/60 uppercase text-xs tracking-wider">
                <tr>
                    <th class="p-4 text-left">ID</th>
                    <th class="p-4 text-left">Name</th>
                    <th class="p-4 text-left">Username</th>
                    <th class="p-4 text-left">Contact Number</th>
                    <th class="p-4 text-left">Actions</th>
                </tr>
            </thead>

            <!-- ROWS -->
            <tbody class="divide-y divide-white/10">

            <?php while($user = mysqli_fetch_assoc($result)){ ?>

                <tr class="hover:bg-white/5 transition">

                    <td class="p-4 text-white/40">
                        #<?php echo $user['id']; ?>
                    </td>

                    <td class="p-4 font-medium">
                        <?php echo $user['fullname']; ?>
                    </td>

                    <td class="p-4 text-white/60">
                        <?php echo $user['username']; ?>
                    </td>
                    <td class="p-4 text-white/60">
                        <?php echo $user['contact_number']; ?>
                    </td>

                    <td class="p-4">

                        <div class="flex flex-wrap gap-2">

                            <a href="edit_user.php?id=<?php echo $user['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-blue-500/20 text-blue-300 border border-blue-500/30 hover:bg-blue-500/30 transition">
                                Edit
                            </a>

                            <a href="set_password.php?id=<?php echo $user['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-yellow-500/20 text-yellow-300 border border-yellow-500/30 hover:bg-yellow-500/30 transition">
                                Reset Password
                            </a>

                            <a href="delete_user.php?id=<?php echo $user['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-red-500/20 text-red-300 border border-red-500/30 hover:bg-red-500/30 transition"
                               onclick="return confirm('Delete this user?')">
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