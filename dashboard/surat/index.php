<?php
require_once '../../config/config.php';
include '../header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Daftar Permohonan Surat</h4>
  <table class="table table-bordered table-striped table-sm">
    <thead>
      <tr>
        <th>Nama</th>
        <th>NIK</th>
        <th>Jenis Surat</th>
        <th>Status</th>
        <th>Tgl Permohonan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $q = $conn->query("SELECT * FROM surat_permohonan ORDER BY created_at DESC");
      while($row = $q->fetch_assoc()):
      ?>
      <tr>
        <td><?= $row['nama_warga'] ?></td>
        <td><?= $row['nik'] ?></td>
        <td><?= $row['jenis_surat'] ?></td>
        <td><span class="badge bg-secondary"><?= $row['status'] ?></span></td>
        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
        <td><a href="surat_view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">Lihat</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include '../footer.php'; ?>

