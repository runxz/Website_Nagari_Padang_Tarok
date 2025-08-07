<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$uploadDir = '../../uploads/';
$allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
$maxSize = 2 * 1024 * 1024;

$aksi = $_POST['aksi'] ?? '';

function sanitizeFileName($name) {
    return preg_replace('/[^a-zA-Z0-9\._-]/', '', $name);
}

function handleUpload($field) {
    global $uploadDir, $allowedExts, $maxSize;

    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;

    $file = $_FILES[$field];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExts)) return null;
    if ($file['size'] > $maxSize) return null;

    $filename = time() . '_' . sanitizeFileName($file['name']);
    move_uploaded_file($file['tmp_name'], $uploadDir . $filename);
    return $filename;
}

// === TAMBAH ===
if ($aksi === 'tambah') {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $urutan = (int)$_POST['urutan'];
    $foto = handleUpload('foto');

    if ($foto) {
        $stmt = $conn->prepare("INSERT INTO aparatur (nama, jabatan, foto, urutan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nama, $jabatan, $foto, $urutan);
        $stmt->execute();
    }
    header('Location: aparatur.php');
    exit;
}

// === EDIT ===
if ($aksi === 'edit') {
    $id = (int)$_POST['id'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $urutan = (int)$_POST['urutan'];
    $foto = handleUpload('foto');

    if ($foto) {
        // delete old photo
        $old = $conn->query("SELECT foto FROM aparatur WHERE id = $id")->fetch_assoc();
        if ($old && file_exists($uploadDir . $old['foto'])) {
            unlink($uploadDir . $old['foto']);
        }

        $stmt = $conn->prepare("UPDATE aparatur SET nama=?, jabatan=?, foto=?, urutan=? WHERE id=?");
        $stmt->bind_param("sssii", $nama, $jabatan, $foto, $urutan, $id);
    } else {
        $stmt = $conn->prepare("UPDATE aparatur SET nama=?, jabatan=?, urutan=? WHERE id=?");
        $stmt->bind_param("ssii", $nama, $jabatan, $urutan, $id);
    }
    $stmt->execute();
    header('Location: aparatur.php');
    exit;
}

// === HAPUS ===
if ($aksi === 'hapus') {
    $id = (int)$_GET['id'];
    $old = $conn->query("SELECT foto FROM aparatur WHERE id = $id")->fetch_assoc();
    if ($old && file_exists($uploadDir . $old['foto'])) {
        unlink($uploadDir . $old['foto']);
    }
    $conn->query("DELETE FROM aparatur WHERE id = $id");
    header('Location: aparatur.php');
    exit;
}

http_response_code(400);
echo "Permintaan tidak valid.";
