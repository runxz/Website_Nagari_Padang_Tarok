<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$aksi = $_POST['aksi'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];
$tipe = $_POST['tipe'];
$is_utama = isset($_POST['is_utama']) ? 1 : 0;
$author_id = $_SESSION['user']['id'];

$gambar = null;
if ($_FILES['gambar']['size'] > 0) {
    $nama = basename($_FILES['gambar']['name']);
    $upload_dir = '../../uploads/';
    $gambar = $nama;
    move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $nama);
}

if ($aksi === 'tambah') {
    $stmt = $conn->prepare("INSERT INTO posts (judul, isi, gambar, tipe, is_utama, author_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssii", $judul, $isi, $gambar, $tipe, $is_utama, $author_id);
    $stmt->execute();
    header("Location: post.php");

} elseif ($aksi === 'edit') {
    $id = $_POST['id'];
    if ($gambar) {
        $stmt = $conn->prepare("UPDATE posts SET judul=?, isi=?, gambar=?, tipe=?, is_utama=? WHERE id=?");
        $stmt->bind_param("ssssii", $judul, $isi, $gambar, $tipe, $is_utama, $id);
    } else {
        $stmt = $conn->prepare("UPDATE posts SET judul=?, isi=?, tipe=?, is_utama=? WHERE id=?");
        $stmt->bind_param("sssii", $judul, $isi, $tipe, $is_utama, $id);
    }
    $stmt->execute();
    header("Location: post.php");
}
