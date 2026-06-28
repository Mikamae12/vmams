<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();

    include '../auth/check_role.php';
    requireRole('procurement');
}

include '../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<title>Create Appointment</title>
</head>

<body class="bg-slate-950 text-white">

<!-- BACK BUTTON -->
<div class="max-w-4xl mx-auto mt-8 px-4">
    <a href="dashboard.php"
       class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 transition px-4 py-2 rounded-xl text-sm">
        ← Back
    </a>
</div>

<!-- FORM CARD -->
<div class="max-w-4xl mx-auto mt-6 bg-slate-900/60 border border-slate-800 rounded-2xl shadow-xl p-8">

    <h1 class="text-3xl font-bold mb-2">Create Appointment</h1>

    <p class="text-slate-400 text-sm mb-6">
        Fill in visitor details and schedule information
    </p>

    <form action="save_appointment.php"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5"
          onsubmit="return validateForm()">

        <!-- GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <input
                name="visitor_name"
                placeholder="Visitor Name"
                required
                class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full focus:outline-none focus:border-emerald-500">

            <input
                name="company"
                placeholder="Company"
                required
                class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full focus:outline-none focus:border-emerald-500">

            <input
                type="time"
                name="expected_time"
                required
                class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full focus:outline-none focus:border-emerald-500">

            <input
                type="date"
                name="visit_date"
                required
                class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full focus:outline-none focus:border-emerald-500">

        </div>

        <!-- VISIT TYPE -->
        <div>
            <label class="text-slate-400 text-sm">
                Visit Type
            </label>

            <select
                name="visit_type"
                class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full mt-1">

                <option value="meeting">Meeting</option>
                <option value="restricted">Restricted Area</option>

            </select>
        </div>

        <!-- LOI REQUIRED -->
        <div>
            <label class="text-slate-400 text-sm">
                LOI Required
            </label>

           <select
    name="loi_required"
    id="loi_required"
    onchange="toggleLOI()"
    class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full mt-1">

    <option value="no">No</option>
    <option value="yes">Yes</option>
    <option value="provide_on_arrival">Provide on Arrival</option>

</select>
        </div>

        <!-- FILE UPLOAD -->
        <div id="loiUploadSection" class="hidden">

            <label class="text-slate-400 text-sm">
                Upload LOI File
            </label>

            <input
                type="file"
                name="loi_file"
                id="loi_file"
                accept=".pdf,.jpg,.jpeg,.png"
                class="bg-slate-800 border border-slate-700 rounded-xl p-3 w-full mt-1">

            <p class="text-xs text-slate-500 mt-2">
                Required when LOI is marked as Yes.
            </p>

        </div>

        <!-- SUBMIT -->
        <button
            class="w-full bg-emerald-500 hover:bg-emerald-600 transition text-white font-semibold py-3 rounded-xl">

            Save Appointment

        </button>

    </form>

</div>

<script>

function toggleLOI(){

    const loi = document.getElementById('loi_required').value;
    const section = document.getElementById('loiUploadSection');

    if(loi === 'yes'){
        section.classList.remove('hidden');
    }else{
        section.classList.add('hidden');
    }
}

function validateForm(){

    const loi = document.getElementById('loi_required').value;
    const file = document.getElementById('loi_file').value;

    if(loi === 'yes' && file === ''){

        alert('Please upload an LOI file.');

        return false;
    }

    return true;
}

</script>

</body>
</html>