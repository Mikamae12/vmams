<?php
session_start();


include '../config/database.php';

$error = "";

if(isset($_POST['login'])){

    $password = $_POST['password'];

    // CHANGE THIS PASSWORD
   $result = mysqli_query($conn, "SELECT guard_password FROM settings LIMIT 1");
    $row = mysqli_fetch_assoc($result);

$guardPassword = $row['guard_password'];

    if($password === $guardPassword){

        $_SESSION['guard_access'] = true;

        header("Location: select_guard.php");
        exit();

    } else {

        $error = "Invalid Guard Station Password.";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Guard Station Access</title>
<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-gradient-to-br from-sky-100 via-blue-100 to-indigo-100 flex items-center justify-center">

<div class="w-full max-w-md px-6">

    <div class="bg-white/70 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white p-8 text-center">

            <div class="text-6xl mb-3">🔐</div>

            <h1 class="text-3xl font-bold">
                Guard Station
            </h1>

            <p class="text-white/80 mt-2">
                Enter Access Password
            </p>

        </div>

        <div class="p-8">

            <?php if($error){ ?>

                <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-4">
                    <?php echo $error; ?>
                </div>

            <?php } ?>

            <form method="POST">

                <input
                type="password"
                name="password"
                placeholder="Enter Password"
                required
                class="w-full border border-slate-300 rounded-xl p-4 mb-5">

                <button
                type="submit"
                name="login"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-4 rounded-xl">

                    Continue

                </button>

            </form>

            <a href="../index.php"
               class="block text-center mt-4 bg-slate-200 hover:bg-slate-300 py-3 rounded-xl">

                Back

            </a>

        </div>

    </div>

</div>

</body>
</html>