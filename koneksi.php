<?php

// Database configuration
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "learnhire_db";

// Establish database connection
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli(
        $host,
        $username,
        $password,
        $database
    );

    // Set character encoding
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}