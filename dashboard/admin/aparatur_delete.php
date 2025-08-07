<?php
require_once '../../config/config.php';
require_once '../../includes/session.php';

if (!in_array($_SESSION['user']['role'], ['admin'])) die('Akses ditolak');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data aparatur
$aparatur = $conn->query("SELECT * FROM aparatur WHERE id = $id")->fetch_assoc();

if (!$aparatur) {
  $_SESSION['error'] = "Data tidak ditemukan.";
  header('Location: aparatur.php');
  exit;
}

// Hapus file foto jika ada
if ($aparatur['foto'] && file_exists("../../uploads/" . $aparatur['foto'])) {
  unlink("../../uploads/" . $aparatur['foto']);
}

// Hapus dari database
$conn->query("DELETE FROM aparatur WHERE id = $id");

$_SESSION['success'] = "Data aparatur berhasil dihapus.";
header('Location: aparatur.php');
exit;
