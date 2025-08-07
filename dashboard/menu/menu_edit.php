<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM menus WHERE id = $id")->fetch_assoc();
$menus = $conn->query("SELECT * FROM menus WHERE parent_id IS NULL AND id != $id");
?>

<form action="menu_process.php" method="POST">
  <input type="hidden" name="aksi" value="edit">
  <input type="hidden" name="id" value="<?= $data['id'] ?>">

  <div class="modal-header">
    <h5 class="modal-title">Edit Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
  </div>

  <div class="modal-body">
    <div class="mb-2">
      <label class="form-label">Nama Menu</label>
      <input type="text" name="nama_menu" class="form-control" value="<?= $data['nama_menu'] ?>" required>
    </div>

    <div class="mb-2">
      <label class="form-label">Parent Menu</label>
      <select name="parent_id" class="form-select">
        <option value="">-- Tidak Ada --</option>
        <?php while ($menu = $menus->fetch_assoc()): ?>
          <option value="<?= $menu['id'] ?>" <?= ($data['parent_id'] == $menu['id']) ? 'selected' : '' ?>>
            <?= $menu['nama_menu'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-2">
      <label class="form-label">URL</label>
      <input type="text" name="url" class="form-control" value="<?= $data['url'] ?>">
    </div>

    <div class="mb-2">
      <label class="form-label">Urutan</label>
      <input type="number" name="urutan" class="form-control" value="<?= $data['urutan'] ?>">
    </div>

    <div class="form-check">
      <input type="checkbox" class="form-check-input" name="is_active" <?= $data['is_active'] ? 'checked' : '' ?>>
      <label class="form-check-label">Aktif</label>
    </div>
  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button type="submit" class="btn btn-primary">Update</button>
  </div>
</form>
