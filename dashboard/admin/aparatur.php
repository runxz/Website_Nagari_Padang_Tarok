<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';
include '../header.php';

$aparatur = $conn->query("SELECT * FROM aparatur ORDER BY urutan ASC, id ASC");
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3">
    <h4>Data Aparatur Nagari</h4>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah</button>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Foto</th>
          <th>Nama</th>
          <th>Jabatan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while($a = $aparatur->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><img src="../../uploads/<?= $a['foto'] ?>" width="60"></td>
          <td><?= htmlspecialchars($a['nama']) ?></td>
          <td><?= htmlspecialchars($a['jabatan']) ?></td>
          <td>
            <a href="aparatur_edit.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="aparatur_delete.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" action="aparatur_process.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="aksi" value="tambah">
      <div class="modal-header"><h5 class="modal-title">Tambah Aparatur</h5></div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Jabatan</label>
          <input type="text" name="jabatan" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Foto (png/jpg)</label>
          <input type="file" name="foto" accept="image/*" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php include '../footer.php'; ?>
