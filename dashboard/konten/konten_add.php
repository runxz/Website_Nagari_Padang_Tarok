<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

if (!in_array($_SESSION['user']['role'], ['operator', 'admin'])) die('Akses ditolak');

$menus = $conn->query("SELECT id, nama_menu FROM menus ORDER BY nama_menu");

include '../header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Tambah Konten</h4>

  <form action="konten_process.php" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-white shadow-sm">
    <input type="hidden" name="aksi" value="tambah">

    <div class="mb-3">
      <label class="form-label">Jenis Konten</label>
      <select name="jenis" class="form-select" required>
        <option value="artikel">Artikel</option>
        <option value="pengumuman">Pengumuman</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Menu</label>
      <select name="menu_id" class="form-select" required>
        <?php while($m = $menus->fetch_assoc()): ?>
        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama_menu']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Isi</label>
      <textarea name="isi" id="ckeditorKonten" rows="6" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Gambar Thumbnail (opsional)</label>
      <input type="file" name="gambar" class="form-control">
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
    </div>
  </form>
</div>
<!-- CKEditor Script (tempatkan sebelum footer include) -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
ClassicEditor
  .create(document.querySelector('#ckeditorKonten'), {
    ckfinder: {
      uploadUrl: 'upload.php'
    }
  })
  .catch(error => console.error(error));
</script>
<?php include '../footer.php'; ?>
