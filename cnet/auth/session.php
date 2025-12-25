<?php
session_start();

// Set timeout period in seconds (e.g., 12 seconds)
$inactive = 900;

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/index.php");
    exit();
}

// Check if login time is set
if (isset($_SESSION['login_time'])) {
    $session_life = time() - $_SESSION['login_time'];

    if ($session_life > $inactive) {
        session_unset();
        session_destroy();
        header("Location: ../auth/index.php?session=expired");
        exit();
    }
}

// Update session time
$_SESSION['login_time'] = time();
?>
