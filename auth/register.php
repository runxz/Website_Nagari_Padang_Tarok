<?php
session_start();
require_once '../config/config.php';

$nama     = trim($_POST['nama']);
$nik      = trim($_POST['nik']);
$email    = trim($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role     = in_array($_POST['role'], ['admin', 'warga']) ? $_POST['role'] : 'warga';

// Cek duplikat NIK/email
$cek = $conn->prepare("SELECT id FROM users WHERE nik = ? OR email = ?");
$cek->bind_param("ss", $nik, $email);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    $_SESSION['error'] = "NIK atau Email sudah terdaftar.";
    header("Location: ./register.php");
    exit;
}

// Simpan user baru
$stmt = $conn->prepare("INSERT INTO users (nama, nik, email, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama, $nik, $email, $password, $role);

if ($stmt->execute()) {
    $_SESSION['success'] = "Akun berhasil dibuat sebagai $role. Silakan login.";
    header("Location: ./register.php");
} else {
    $_SESSION['error'] = "Registrasi gagal.";
    header("Location: ./register.php");
}
