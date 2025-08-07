<?php
require_once '../../config/config.php';

session_start();
if ($_SESSION['user']['role'] !== 'warga') {
    die("Akses khusus warga");
}
$nama = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nik = $_POST['nik'];
  $jenis = $_POST['jenis_surat'];
  $ket = $_POST['keterangan'];

  $stmt = $conn->prepare("INSERT INTO surat_permohonan (nama_warga, nik, jenis_surat, keterangan) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $nama, $nik, $jenis, $ket);
  $stmt->execute();
  header("Location: riwayat_surat.php");
  exit;
}
include '../header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Ajukan Permohonan Surat</h4>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">NIK</label>
      <input type="text" name="nik" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis Surat</label>
      <select name="jenis_surat" class="form-select" required>
        <option value="">-- Pilih Jenis Surat --</option>
        <option>Surat Keterangan Domisili</option>
        <option>Surat Keterangan Usaha</option>
        <option>Surat Pengantar SKCK</option>
        <option>Surat Keterangan Tidak Mampu</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan Tambahan</label>
      <textarea name="keterangan" rows="4" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Kirim Permohonan</button>
    <a href="dashboard_warga.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php include '../footer.php'; ?>