<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$aksi = $_POST['aksi'];
$menu_id = $_POST['menu_id'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];
$author_id = $_SESSION['user']['id'];

$gambar = null;
if (isset($_FILES['gambar']) && $_FILES['gambar']['size'] > 0) {
    $target_dir = "../../uploads/";
    $gambar = basename($_FILES['gambar']['name']);
    $target_file = $target_dir . $gambar;
    move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file);
}

if ($aksi == 'tambah') {
    $stmt = $conn->prepare("INSERT INTO contents (menu_id, judul, isi, gambar, author_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssi", $menu_id, $judul, $isi, $gambar, $author_id);
    $stmt->execute();
    header("Location: konten.php");

} elseif ($aksi == 'edit') {
    $id = $_POST['id'];
    if ($gambar) {
        $stmt = $conn->prepare("UPDATE contents SET menu_id=?, judul=?, isi=?, gambar=? WHERE id=?");
        $stmt->bind_param("isssi", $menu_id, $judul, $isi, $gambar, $id);
    } else {
        $stmt = $conn->prepare("UPDATE contents SET menu_id=?, judul=?, isi=? WHERE id=?");
        $stmt->bind_param("issi", $menu_id, $judul, $isi, $id);
    }
    $stmt->execute();
    header("Location: konten.php");
}
