<?php

session_start();

/* clear current guard session */
unset($_SESSION['guard_id']);
unset($_SESSION['guard_name']);

/* optional: destroy fully if you want strict mode */
// session_destroy();

header("Location: select_guard.php");
exit();
?>