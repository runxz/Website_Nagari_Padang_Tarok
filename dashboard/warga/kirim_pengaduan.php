<?php
require_once '../../config/config.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warga') {
    die("Akses khusus warga.");
}

$nama = $_SESSION['user']['nama'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isi = $_POST['isi'];
    $fotoName = '';

    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "../../uploads/";
        $fotoName = time() . '_' . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fotoName;
        move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO pengaduan_warga (nama_warga, isi, foto) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $isi, $fotoName);
    $stmt->execute();

    header("Location: riwayat_pengaduan.php");
    exit;
}

include 'header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Form Pengaduan Warga</h4>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Isi Pengaduan</label>
      <textarea name="isi" class="form-control" rows="5" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Upload Foto Bukti (Opsional)</label>
      <input type="file" name="foto" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-warning">Kirim Pengaduan</button>
    <a href="dashboard_warga.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php include 'footer.php'; ?>
