<?php
require_once '../../config/config.php';
require_once '../../includes/session.php';

if (!in_array($_SESSION['user']['role'], ['admin'])) die('Akses ditolak');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = $conn->query("SELECT * FROM aparatur WHERE id = $id")->fetch_assoc();

if (!$data) {
  echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
  exit;
}
?>

<?php include '../header.php'; ?>

<div class="container mt-4">
  <h4 class="mb-3">Edit Aparatur</h4>

  <form action="aparatur_process.php" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-white shadow-sm">
    <input type="hidden" name="aksi" value="edit">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jabatan</label>
      <input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($data['jabatan']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Urutan Tampil</label>
      <input type="number" name="urutan" class="form-control" value="<?= (int)$data['urutan'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Foto Saat Ini</label><br>
      <?php if ($data['foto']): ?>
        <img src="../../uploads/<?= $data['foto'] ?>" alt="Foto" class="img-thumbnail mb-2" style="max-width: 200px;">
      <?php else: ?>
        <div class="text-muted">Belum ada foto</div>
      <?php endif; ?>
    </div>

    <div class="mb-3">
      <label class="form-label">Ganti Foto (opsional)</label>
      <input type="file" name="foto" class="form-control">
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </div>
  </form>
</div>

<?php include '../footer.php'; ?>
