<?php

session_start();


// Remove admin session data

unset($_SESSION['admin']);

unset($_SESSION['admin_name']);



// Destroy session

session_destroy();



// Redirect to admin login

header("Location: index.php");

exit();


?>