<?php
require_once '../../config/config.php';
include 'header.php';

$id = intval($_GET['id']);
$q = $conn->query("SELECT * FROM surat_permohonan WHERE id=$id");
$data = $q->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $status = $_POST['status'];
  $conn->query("UPDATE surat_permohonan SET status='$status' WHERE id=$id");
  header("Location: surat_index.php");
  exit;
}
?>

<div class="container mt-4">
  <h4 class="mb-3">Detail Permohonan Surat</h4>

  <table class="table">
    <tr><th>Nama</th><td><?= $data['nama_warga'] ?></td></tr>
    <tr><th>NIK</th><td><?= $data['nik'] ?></td></tr>
    <tr><th>Jenis Surat</th><td><?= $data['jenis_surat'] ?></td></tr>
    <tr><th>Keterangan</th><td><?= nl2br($data['keterangan']) ?></td></tr>
    <tr><th>Status</th><td><strong><?= $data['status'] ?></strong></td></tr>
    <tr><th>Tanggal</th><td><?= $data['created_at'] ?></td></tr>
  </table>

  <form method="post" class="mt-3">
    <label for="status">Ubah Status:</label>
    <select name="status" class="form-select mb-3">
      <option <?= $data['status']=='menunggu'?'selected':'' ?> value="menunggu">Menunggu</option>
      <option <?= $data['status']=='diproses'?'selected':'' ?> value="diproses">Diproses</option>
      <option <?= $data['status']=='selesai'?'selected':'' ?> value="selesai">Selesai</option>
    </select>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="surat_index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php include 'footer.php'; ?>
