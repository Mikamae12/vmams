<?php

session_start();

include '../auth/check_role.php';
requireRole('admin');

include '../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Add User</title>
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

        <h1 class="text-3xl font-bold mb-2">Add Procurement User</h1>
        <p class="text-slate-400 text-sm mb-6">
            Create a new staff account for procurement access
        </p>

        <form action="save_user.php" method="POST" class="space-y-5">

            <div class="space-y-4">

                <input
                type="text"
                name="fullname"
                placeholder="Full Name"
                required
                class="w-full bg-slate-800 border border-slate-700 p-3 rounded-xl focus:outline-none focus:border-emerald-500">

                <input
                type="text"
                name="username"
                placeholder="Username"
                required
                minlength="6"
                class="w-full bg-slate-800 border border-slate-700 p-3 rounded-xl focus:outline-none focus:border-emerald-500">

                 <input
                type="text"
                name="contact_number"
                placeholder="Contact Number"
                required
                class="w-full bg-slate-800 border border-slate-700 p-3 rounded-xl focus:outline-none focus:border-emerald-500">

                <input
type="password"
name="password"
placeholder="Password"
required
minlength="8"
pattern="^(?=.*[A-Za-z])(?=.*\d).{8,}$"
title="Password must be at least 8 characters and contain both letters and numbers."
class="w-full bg-slate-800 border border-slate-700 p-3 rounded-xl focus:outline-none focus:border-emerald-500">
            </div>

            <!-- ACTIONS -->
            <div class="flex gap-3 pt-4">

                <button
                class="flex-1 bg-emerald-500 hover:bg-emerald-600 transition text-white font-semibold py-3 rounded-xl">
                    Save User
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