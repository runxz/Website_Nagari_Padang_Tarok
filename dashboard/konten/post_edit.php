<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM posts WHERE id = $id")->fetch_assoc();
?>

<form action="post_process.php" method="POST" enctype="multipart/form-data">
  <input type="hidden" name="aksi" value="edit">
  <input type="hidden" name="id" value="<?= $data['id'] ?>">

  <div class="modal-header">
    <h5 class="modal-title">Edit Artikel / Pengumuman</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
  </div>
  <div class="modal-body">
    <div class="mb-2">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
    </div>
    <div class="mb-2">
      <label class="form-label">Tipe</label>
      <select name="tipe" class="form-select">
        <option value="artikel" <?= $data['tipe'] == 'artikel' ? 'selected' : '' ?>>Artikel</option>
        <option value="pengumuman" <?= $data['tipe'] == 'pengumuman' ? 'selected' : '' ?>>Pengumuman</option>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label">Isi</label>
      <textarea name="isi" id="ckeditorEdit"class="form-control" rows="5"><?= htmlspecialchars($data['isi']) ?></textarea>
    </div>
    <div class="mb-2">
      <label class="form-label">Ganti Gambar</label>
      <input type="file" name="gambar" class="form-control">
    </div>
    <div class="form-check">
      <input type="checkbox" class="form-check-input" name="is_utama" <?= $data['is_utama'] ? 'checked' : '' ?>>
      <label class="form-check-label">Berita Utama?</label>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button type="submit" class="btn btn-primary">Update</button>
  </div>
</form>
