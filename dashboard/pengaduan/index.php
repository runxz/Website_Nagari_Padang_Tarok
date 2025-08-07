<?php
require_once '../../config/config.php';
include '../header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Daftar Pengaduan Warga</h4>
  <table class="table table-bordered table-striped table-sm">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Isi Pengaduan</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $q = $conn->query("SELECT * FROM pengaduan_warga ORDER BY created_at DESC");
      while($row = $q->fetch_assoc()):
      ?>
      <tr>
        <td><?= $row['nama_warga'] ?></td>
        <td><?= substr(strip_tags($row['isi']), 0, 60) . '...' ?></td>
        <td><span class="badge bg-warning"><?= $row['status'] ?></span></td>
        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
        <td><a href="pengaduan_view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">Lihat</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include '../footer.php'; ?>