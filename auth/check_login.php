<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check user is logged in
if (!isset($_SESSION['user_id'])) {

    // Determine project root directory
    $scriptDirectory = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $currentFolder = basename($scriptDirectory);

    if (in_array($currentFolder, ['admin', 'user', 'auth'])) {
        $projectRoot = dirname($scriptDirectory);
    } else {
        $projectRoot = $scriptDirectory;
    }

    // Redirect to login page
    header('Location: ' . $projectRoot . '/login.php');
    exit;
}