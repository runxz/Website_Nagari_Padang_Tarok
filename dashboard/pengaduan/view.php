<?php
require_once '../../config/config.php';
include 'header.php';

$id = intval($_GET['id']);
$q = $conn->query("SELECT * FROM pengaduan_warga WHERE id=$id");
$data = $q->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $status = $_POST['status'];
  $conn->query("UPDATE pengaduan_warga SET status='$status' WHERE id=$id");
  header("Location: pengaduan_index.php");
  exit;
}
?>

<div class="container mt-4">
  <h4 class="mb-3">Detail Pengaduan Warga</h4>

  <table class="table">
    <tr><th>Nama</th><td><?= $data['nama_warga'] ?></td></tr>
    <tr><th>Isi Pengaduan</th><td><?= nl2br($data['isi']) ?></td></tr>
    <tr><th>Status</th><td><strong><?= $data['status'] ?></strong></td></tr>
    <tr><th>Tanggal</th><td><?= $data['created_at'] ?></td></tr>
  </table>

  <form method="post" class="mt-3">
    <label for="status">Ubah Status:</label>
    <select name="status" class="form-select mb-3">
      <option <?= $data['status']=='baru'?'selected':'' ?> value="baru">Baru</option>
      <option <?= $data['status']=='diproses'?'selected':'' ?> value="diproses">Diproses</option>
      <option <?= $data['status']=='selesai'?'selected':'' ?> value="selesai">Selesai</option>
    </select>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="pengaduan_index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php include 'footer.php'; ?>
