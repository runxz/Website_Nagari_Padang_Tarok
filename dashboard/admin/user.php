<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

if ($_SESSION['user']['role'] !== 'admin') {
    die("Akses khusus admin");
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
include '../header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Kelola User</h4>

  <table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Nama</th>
        <th>NIK</th>
        <th>Email</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($u = $users->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($u['nama']) ?></td>
        <td><?= htmlspecialchars($u['nik']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><span class="badge bg-info text-dark"><?= $u['role'] ?></span></td>
        <td>
          <?php if ($u['id'] != $_SESSION['user']['id']): ?>
            <button class="btn btn-sm btn-warning btn-edit-role" 
                    data-id="<?= $u['id'] ?>" 
                    data-nama="<?= htmlspecialchars($u['nama']) ?>"
                    data-role="<?= $u['role'] ?>">
              Edit Role
            </button>
            <a href="hapus_user.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
          <?php else: ?>
            <span class="text-muted">Akun aktif</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Modal Edit Role -->
<div class="modal fade" id="modalEditRole" tabindex="-1" aria-labelledby="editRoleLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="ubah_role.php" class="modal-content">
      <input type="hidden" name="user_id" id="editUserId">
      <div class="modal-header">
        <h5 class="modal-title" id="editRoleLabel">Edit Role User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p id="editUserName" class="mb-2 fw-bold"></p>
        <label for="editRole" class="form-label">Pilih Role Baru:</label>
        <select name="new_role" id="editRole" class="form-select" required>
          <option value="warga">Warga</option>
          <option value="operator">Operator</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('.btn-edit-role').forEach(btn => {
  btn.addEventListener('click', () => {
    const userId = btn.getAttribute('data-id');
    const nama = btn.getAttribute('data-nama');
    const role = btn.getAttribute('data-role');

    document.getElementById('editUserId').value = userId;
    document.getElementById('editUserName').textContent = 'Nama: ' + nama;
    document.getElementById('editRole').value = role;

    new bootstrap.Modal(document.getElementById('modalEditRole')).show();
  });
});
</script>

<?php include '../footer.php'; ?>
