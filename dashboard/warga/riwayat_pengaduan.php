<?php
require_once '../../config/config.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warga') {
    die("Akses khusus warga.");
}

$nama = $_SESSION['user']['nama'];

include 'header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Riwayat Pengaduan</h4>

  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>Isi Pengaduan</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Foto</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $stmt = $conn->prepare("SELECT * FROM pengaduan_warga WHERE nama=? ORDER BY created_at DESC");
      $stmt->bind_param("s", $nama);
      $stmt->execute();
      $result = $stmt->get_result();
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
        <td><span class="badge bg-info"><?= $row['status'] ?></span></td>
        <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
        <td><?php if ($row['foto']): ?>
  <img src="../../uploads/<?= $row['foto'] ?>" width="100" class="img-thumbnail mb-2"><br>
<?php endif; ?>
<?= nl2br(htmlspecialchars($row['isi'])) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
