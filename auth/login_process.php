<?php
session_start();

require_once '../koneksi.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Get form input
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Check whether both fields are filled
if ($email === '' || $password === '') {
    header('Location: ../login.php');
    exit;
}

// Find the account by email
$stmt = $conn->prepare(
    "SELECT id, name, email, password, role
     FROM users
     WHERE email = ?
     LIMIT 1"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

// Verify account and password
if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo "Email atau kata sandi salah.";
    echo '<br><a href="../login.php">Kembali ke halaman login</a>';
    exit;
}

// Regenerate session ID for security
session_regenerate_id(true);

// Store authenticated user information
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role'] = $user['role'];

// Login successful
header('Location: ../index.php');
exit;