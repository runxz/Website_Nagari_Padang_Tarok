<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

if ($_SESSION['user']['role'] !== 'admin') {
    die("Akses ditolak");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $new_role = $_POST['new_role'];

    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si", $new_role, $user_id);
    $stmt->execute();

    header("Location: kelola_user.php");
    exit;
}
?>
