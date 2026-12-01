<?php

// Start the current session
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect back to the homepage
header('Location: ../index.php');
exit;