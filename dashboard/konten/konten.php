<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

if (!in_array($_SESSION['user']['role'], ['admin', 'operator'])) {
    die("Akses ditolak");
}

include '../header.php';

$result = $conn->query("SELECT contents.*, menus.nama_menu 
                        FROM contents 
                        LEFT JOIN menus ON menus.id = contents.menu_id 
                        ORDER BY contents.created_at DESC");
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Konten Artikel</h4>
    <a href="konten_add.php" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-circle"></i> Tambah Konten
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th>Judul</th>
          <th>Menu</th>
          <th>Penulis</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['judul']) ?></td>
          <td><?= htmlspecialchars($row['nama_menu']) ?></td>
          <td><?= htmlspecialchars($row['author_id']) ?></td>
          <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
          <td>
            <a href="konten_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="konten_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus konten ini?')">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../footer.php'; ?>
