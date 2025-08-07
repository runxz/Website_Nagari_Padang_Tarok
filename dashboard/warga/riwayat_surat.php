<?php
require_once '../../config/config.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warga') {
    die("Akses khusus untuk warga.");
}

$nama = $_SESSION['user']['nama']; // Pastikan sesuai dengan nama kolom di tabel user
?>

<div class="container mt-4">
  <h4 class="mb-3">Riwayat Permohonan Surat</h4>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Jenis Surat</th>
        <th>Keterangan</th>
        <th>Status</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $q = $conn->prepare("SELECT * FROM surat_permohonan WHERE nama_warga=? ORDER BY created_at DESC");
      $q->bind_param("s", $nama);
      $q->execute();
      $result = $q->get_result();
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= htmlspecialchars($row['jenis_surat']) ?></td>
        <td><?= htmlspecialchars($row['keterangan']) ?></td>
        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['status']) ?></span></td>
        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
