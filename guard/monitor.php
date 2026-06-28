<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['guard_access'])){
    header("Location: guard_login.php");
    exit();
}

include '../config/database.php';

if(!isset($_SESSION['guard_id'])){
    header("Location: select_guard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Guard Monitoring</title>
<script src="https://cdn.tailwindcss.com"></script>
<meta http-equiv="refresh" content="300">

</head>

<body class="min-h-screen bg-gradient-to-br from-sky-100 via-blue-100 to-indigo-100 text-slate-800">

<div class="p-6">

    <!-- HEADER -->
    <div class="bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-6 mb-6 shadow-xl">

        <div class="flex flex-col lg:flex-row justify-between items-center gap-4">

            <div>
                <h1 class="text-4xl font-bold text-slate-800">
                    Security Monitoring Center
                </h1>

                <p class="text-slate-600 mt-2">
                    Active Guard:
                    <span class="font-semibold text-blue-600">
                        <?php echo $_SESSION['guard_name']; ?>
                    </span>
                </p>
            </div>

            <div class="text-center">
                <p class="text-slate-500 text-sm">LIVE STATUS</p>
                <h2 id="clock" class="text-3xl font-bold text-slate-800"></h2>
            </div>

            <div class="flex flex-wrap gap-2">

                <a href="switch_guard.php"
                   class="bg-yellow-400 hover:bg-yellow-500 text-slate-900 px-4 py-3 rounded-xl transition shadow">
                    Switch Guard
                </a>

                <a href="procurement_staff.php"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-xl transition shadow">
                    Staff Directory
                </a>

                <a href="../auth/logout.php"
                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-xl transition shadow">
                    Logout
                </a>

            </div>

        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl overflow-hidden border border-white/40">

        <table class="w-full">

            <thead class="bg-blue-500 text-white">

                <tr>
                    <th class="p-3 text-left">Visitor</th>
                    <th>Company</th>
                    <th>Expected Time</th>
                    <th>Visit Type</th>
                    <th>LOI</th>
                    <th>Status</th>
                    <th>Arrival</th>
                    <th>Departure</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody id="tableBody">
                <tr>
                    <td colspan="9" class="p-4 text-center text-slate-500">
                        Loading...
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

</div>

<script>

function loadData(){

    fetch('monitor_data.php')
    .then(res => res.json())
    .then(data => {

        let html = "";

        if(data.length === 0){

            html = `
            <tr>
                <td colspan="9" class="p-4 text-center text-slate-500">
                    No visitors scheduled today.
                </td>
            </tr>`;
        }
        else{

            data.forEach(row => {

                let buttons = "";

                if(row.status === "pending"){
                    buttons += `
                    <a href="arrived.php?id=${row.id}"
                       class="bg-green-500 text-white px-2 py-1 rounded">
                       Arrived
                    </a>`;
                }

                else if(row.status === "arrived"){
                    buttons += `
                    <a href="departed.php?id=${row.id}"
                       class="bg-red-500 text-white px-2 py-1 rounded mr-1">
                       Departed
                    </a>

                    <a href="undo_arrived.php?id=${row.id}"
                       class="bg-yellow-400 text-slate-900 px-2 py-1 rounded">
                       Undo
                    </a>`;
                }

                else if(row.status === "departed"){
                    if(row.can_undo_departed == 1){
                        buttons += `
                        <a href="undo_departed.php?id=${row.id}"
                           class="bg-gray-500 text-white px-2 py-1 rounded">
                           Undo
                        </a>`;
                    }
                }

                html += `
                <tr class="border-b border-slate-200">

                    <td class="p-3">${row.visitor_name}</td>
                    <td>${row.company ?? '-'}</td>
                    <td>${row.expected_time ?? '-'}</td>
                    <td>${row.visit_type}</td>
                    <td>${row.loi_required}</td>
                    <td class="capitalize">${row.status}</td>
                    <td>${row.arrival_time ?? '-'}</td>
                    <td>${row.departure_time ?? '-'}</td>
                    <td class="p-2">${buttons}</td>

                </tr>`;
            });
        }

        document.getElementById("tableBody").innerHTML = html;
    });

}

function updateClock(){

    const now = new Date();

    const time = now.toLocaleTimeString();

    document.getElementById('clock').innerHTML =
        `<span class="text-3xl font-bold">${time}</span>`;
}
loadData();
setInterval(loadData, 3000);

updateClock();
setInterval(updateClock, 1000);

</script>

</body>
</html>