<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM contents WHERE id = $id")->fetch_assoc();
$menus = $conn->query("SELECT id, nama_menu FROM menus");

include '../header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Edit Konten</h4>

  <form action="konten_process.php" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-white shadow-sm">
    <input type="hidden" name="aksi" value="edit">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <div class="mb-3">
      <label class="form-label">Menu</label>
      <select name="menu_id" class="form-select">
        <?php while($m = $menus->fetch_assoc()): ?>
          <option value="<?= $m['id'] ?>" <?= $data['menu_id'] == $m['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($m['nama_menu']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Isi</label>
      <textarea name="isi" id="ckeditorEdit" rows="6" class="form-control"><?= htmlspecialchars($data['isi']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Ganti Gambar (kosongkan jika tidak diubah)</label>
      <input type="file" name="gambar" class="form-control">
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Update</button>
    </div>
  </form>
</div>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
ClassicEditor
  .create(document.querySelector('#ckeditorEdit'), {
    ckfinder: {
      uploadUrl: 'upload.php'
    }
  })
  .catch(error => console.error(error));
</script>

<?php include '../footer.php'; ?>
