<?php

session_start();


// Clear candidate session

unset($_SESSION['candidate']);

unset($_SESSION['name']);

unset($_SESSION['parish']);


// Destroy session

session_destroy();


// Return to candidate login

header("Location: index.php");

exit();


?>