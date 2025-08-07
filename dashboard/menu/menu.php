<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Akses ditolak");
}

$result = $conn->query("SELECT * FROM menus ORDER BY urutan ASC");
include '../header.php';
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Menu Navigasi</h4>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
      <i class="bi bi-plus-circle"></i> Tambah Menu
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th>Nama</th>
          <th>Parent</th>
          <th>URL</th>
          <th>Urutan</th>
          <th>Aktif</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_menu']) ?></td>
            <td>
  <?php
    if ($row['parent_id']) {
      $parent = $conn->query("SELECT nama_menu FROM menus WHERE id = {$row['parent_id']}")->fetch_assoc();
      echo htmlspecialchars($parent['nama_menu']);
    } else {
      echo '-';
    }
  ?>
</td>

            <td><?= htmlspecialchars($row['url']) ?></td>
            <td><?= (int)$row['urutan'] ?></td>
            <td>
              <span class="badge bg-<?= $row['is_active'] ? 'success' : 'secondary' ?>">
                <?= $row['is_active'] ? 'Ya' : 'Tidak' ?>
              </span>
            </td>
            <td>
              <button class="btn btn-warning btn-sm btn-edit-menu" data-id="<?= $row['id'] ?>">Edit</button>
              <a href="menu_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $menus = $conn->query("SELECT * FROM menus WHERE parent_id IS NULL"); ?>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="modalTambahMenu" tabindex="-1">
  <div class="modal-dialog">
    <form action="menu_process.php" method="POST" class="modal-content">
      <input type="hidden" name="aksi" value="tambah">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Menu Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info small">Nama menu jangan pakai spasi atau simbol.</div>
        <div class="mb-2">
          <label class="form-label">Nama Menu</label>
          <input type="text" name="nama_menu" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Parent Menu</label>
          <select name="parent_id" class="form-select">
            <option value="">-- Tidak Ada (Menu Utama) --</option>
            <?php while ($menu = $menus->fetch_assoc()): ?>
              <option value="<?= $menu['id'] ?>"><?= htmlspecialchars($menu['nama_menu']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">URL</label>
          <input type="text" name="url" class="form-control">
        </div>
        <div class="mb-2">
          <label class="form-label">Urutan</label>
          <input type="number" name="urutan" class="form-control" value="0">
        </div>
        <div class="form-check">
          <input type="checkbox" name="is_active" id="is_active" class="form-check-input" checked>
          <label class="form-check-label" for="is_active">Aktif</label>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Menu -->
<div class="modal fade" id="modalEditMenu" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" id="editMenuContent">
      <div class="modal-body text-center py-4">
        <div class="spinner-border text-primary" role="status"></div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.btn-edit-menu').forEach(button => {
    button.addEventListener('click', function () {
      const id = this.dataset.id;
      const modal = new bootstrap.Modal(document.getElementById('modalEditMenu'));
      document.getElementById('editMenuContent').innerHTML = '<div class="modal-body text-center py-4"><div class="spinner-border text-primary"></div></div>';

      fetch(`menu_edit.php?id=${id}`)
        .then(res => res.text())
        .then(html => {
          document.getElementById('editMenuContent').innerHTML = html;
        });

      modal.show();
    });
  });
});
</script>

<?php include '../footer.php'; ?>
