<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$aksi = $_POST['aksi'];
$nama = $_POST['nama_menu'];
$parent_id = $_POST['parent_id'] ?: null;
$url = $_POST['url'];
$urutan = $_POST['urutan'];
$is_active = isset($_POST['is_active']) ? 1 : 0;

// Fungsi membuat slug dasar
function generateSlug($text) {
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

// Fungsi slug unik
function makeUniqueSlug($conn, $baseSlug, $excludeId = null) {
    $slug = $baseSlug;
    $i = 1;

    while (true) {
        $query = "SELECT COUNT(*) FROM menus WHERE slug = ?";
        if ($excludeId) {
            $query .= " AND id != ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $slug, $excludeId);
        } else {
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $slug);
        }

        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if ($count == 0) break;
        $slug = $baseSlug . '-' . $i++;
    }

    return $slug;
}

$baseSlug = generateSlug($nama);

if ($aksi === 'tambah') {
    $slug = makeUniqueSlug($conn, $baseSlug);

    $stmt = $conn->prepare("INSERT INTO menus (nama_menu, parent_id, url, urutan, is_active, slug) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $nama, $parent_id, $url, $urutan, $is_active, $slug);
    $stmt->execute();
    header("Location: menu.php");

} elseif ($aksi === 'edit') {
    $id = $_POST['id'];
    $slug = makeUniqueSlug($conn, $baseSlug, $id);

    $stmt = $conn->prepare("UPDATE menus SET nama_menu=?, parent_id=?, url=?, urutan=?, is_active=?, slug=? WHERE id=?");
    $stmt->bind_param("sssissi", $nama, $parent_id, $url, $urutan, $is_active, $slug, $id);
    $stmt->execute();
    header("Location: menu.php");
}
