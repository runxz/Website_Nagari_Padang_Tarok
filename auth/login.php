<?php
session_start();
require_once '../config/config.php';

// Enable full error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Debug input
error_log("LOGIN ATTEMPT: username={$username}");

$sql = "SELECT * FROM users WHERE (nik = ? OR email = ?) LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    die("SQL Error");
}

$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    error_log("Query failed: " . $stmt->error);
    die("Query Error");
}

$user = $result->fetch_assoc();
if ($user) {
    error_log("USER FOUND: id={$user['id']}, role={$user['role']}");
    
    if (password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role']
        ];
        error_log("LOGIN SUCCESS: user_id={$user['id']}");
        header("Location: ../dashboard/index.php");
        exit;
    } else {
        error_log("LOGIN FAILED: Password mismatch for {$username}");
        $_SESSION['error'] = 'Password salah.';
        header("Location: ./login.php");
        exit;
    }
} else {
    error_log("LOGIN FAILED: User not found - {$username}");
    $_SESSION['error'] = 'User tidak ditemukan.';
    header("Location: ./login.php");
    exit;
}
