<?php

// Check whether the user is logged in
require_once 'check_login.php';

// Check whether the user has administrator access
if ($_SESSION['user_role'] !== 'admin') {

    // Determine the project root directory
    $scriptDirectory = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $currentFolder = basename($scriptDirectory);

    if (in_array($currentFolder, ['admin', 'user', 'auth'])) {
        $projectRoot = dirname($scriptDirectory);
    } else {
        $projectRoot = $scriptDirectory;
    }

    // Redirect to homepage
    header('Location: ' . $projectRoot . '/index.php');
    exit;
}