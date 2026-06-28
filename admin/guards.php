<?php
session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM guards ORDER BY guard_name ASC"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Guards</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<<body class="min-h-screen bg-[#070B14] text-white">

<!-- BACKGROUND GLOW -->
<div class="fixed inset-0 pointer-events-none">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-emerald-500/20 blur-[120px]"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-500/10 blur-[120px]"></div>
</div>

<div class="relative max-w-7xl mx-auto p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-4xl font-bold">Guards</h1>
            <p class="text-white/40 text-sm mt-2">
                Manage security personnel accounts
            </p>
        </div>

        <div class="flex gap-3">

            <a href="dashboard.php"
               class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                ← Back
            </a>

            <a href="add_guard.php"
               class="px-4 py-2 rounded-xl bg-emerald-500/90 hover:bg-emerald-500 transition shadow-lg shadow-emerald-500/20">
                + Add Guard
            </a>

        </div>

    </div>

  

    <!-- TABLE -->
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-2xl">

        <table class="w-full text-sm">

            <!-- HEADER -->
            <thead class="bg-white/5 text-white/60 uppercase text-xs tracking-wider">
                <tr>
                    <th class="p-4 text-left">ID</th>
                    <th class="p-4 text-left">Guard Name</th>
                    <th class="p-4 text-left">Actions</th>
                </tr>
            </thead>

            <!-- ROWS -->
            <tbody class="divide-y divide-white/10">

            <?php while($guard = mysqli_fetch_assoc($result)){ ?>

                <tr class="hover:bg-white/5 transition">

                    <td class="p-4 text-white/40">
                        #<?php echo $guard['id']; ?>
                    </td>

                    <td class="p-4 font-medium">
                        <?php echo $guard['guard_name']; ?>
                    </td>

                    <td class="p-4">

                        <div class="flex gap-2">

                            <a href="edit_guard.php?id=<?php echo $guard['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-blue-500/20 text-blue-300 border border-blue-500/30 hover:bg-blue-500/30 transition">
                                Edit
                            </a>

                            <a href="delete_guard.php?id=<?php echo $guard['id']; ?>"
                               class="px-3 py-1 rounded-lg bg-red-500/20 text-red-300 border border-red-500/30 hover:bg-red-500/30 transition"
                               onclick="return confirm('Delete this guard?')">
                                Delete
                            </a>

                        </div>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

</div>
  
<!-- GUARD STATION PASSWORD -->
<div class="mt-10 backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 hover:scale-[1.01] transition">

    <div class="flex items-center justify-between mb-6">
        <h3 class="text-sm text-white/60">Guard Station Security</h3>
        <span class="text-xs text-purple-400">System Control</span>
    </div>

    <form action="update_guard_password.php" method="POST" class="space-y-4">

        <div>
            <label class="text-xs text-white/40">New Guard Station Password</label>
            <input
                type="password"
                name="guard_password"
                required
                placeholder="Enter new password"
                class="w-full mt-2 bg-black/30 border border-white/10 text-white p-4 rounded-xl focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-500/20"
            >
        </div>

        <button
            class="w-full bg-purple-500 hover:bg-purple-600 text-white font-semibold py-3 rounded-xl transition shadow-lg shadow-purple-500/20">

            Update Password
        </button>

    </form>



    </div>

</div>

</body>
</body>
</html>