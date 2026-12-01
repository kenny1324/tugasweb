<?php

// Check administrator access
require_once __DIR__ . '/check_admin.php';

// Connect database
require_once __DIR__ . '/../koneksi.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Get job ID
$jobId = (int) ($_POST['job_id'] ?? 0);

if ($jobId <= 0) {
    header('Location: ../index.php');
    exit;
}

// Delete selected job
try {

    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $jobId);
    $stmt->execute();
    $stmt->close();

    header('Location: ../index.php?deleted=1');
    exit;

} catch (mysqli_sql_exception $e) {

    header('Location: ../index.php?delete_error=1');
    exit;
}

?>