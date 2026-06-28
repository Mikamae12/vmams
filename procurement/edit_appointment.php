<?php
session_start();
include '../config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM appointments WHERE id=$id")
);
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<title>Edit Appointment</title>
</head>

<body class="bg-slate-950 text-white">

<div class="max-w-4xl mx-auto mt-10 px-4">

    <!-- BACK -->
    <a href="appointments.php"
       class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 transition px-4 py-2 rounded-xl text-sm mb-6">
        ← Back
    </a>

    <!-- CARD -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl shadow-xl p-8">

        <h1 class="text-3xl font-bold mb-2">Edit Appointment</h1>
        <p class="text-slate-400 text-sm mb-6">Update visitor information</p>

        <form action="update_appointment.php" method="POST" class="space-y-5">

            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <!-- GRID INPUTS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <input name="visitor_name"
                       value="<?php echo $data['visitor_name']; ?>"
                       class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full focus:outline-none focus:border-blue-500">

                <input name="company"
                       value="<?php echo $data['company']; ?>"
                       class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full focus:outline-none focus:border-blue-500">

                <input type="time"
                       name="expected_time"
                       value="<?php echo $data['expected_time']; ?>"
                       class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full">

                <input type="date"
                       name="visit_date"
                       value="<?php echo $data['visit_date']; ?>"
                       class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full">

            </div>

            <!-- VISIT TYPE -->
            <div>
                <label class="text-slate-400 text-sm">Visit Type</label>
                <select name="visit_type"
                        class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full mt-1">

                    <option value="meeting" <?php if($data['visit_type']=='meeting') echo 'selected'; ?>>
                        Meeting
                    </option>

                    <option value="restricted" <?php if($data['visit_type']=='restricted') echo 'selected'; ?>>
                        Restricted
                    </option>

                </select>
            </div>

            <!-- ACTION -->
            <button class="w-full bg-blue-500 hover:bg-blue-600 transition text-white font-semibold py-3 rounded-xl">
                Update Appointment
            </button>

        </form>

    </div>

</div>

</body>
</html>