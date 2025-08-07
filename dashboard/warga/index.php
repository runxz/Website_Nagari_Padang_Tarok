<?php
require_once '../../config/config.php';
session_start();
if ($_SESSION['user']['role'] !== 'warga') {
    die("Akses khusus warga");
}
$nama = $_SESSION['user'];
include '../header.php';
?>

<div class="container mt-4 mb-5">
  <p class="text-muted">Halo, <strong><?= $_SESSION['user']['nama'] ?></strong> (<?= $_SESSION['user']['role'] ?>)</p>

  <div class="row g-3">
    <!-- Ajukan Surat -->
    <div class="col-12 col-md-6">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-envelope-plus"></i> Ajukan Surat</h5>
          <p class="card-text small text-muted">Ajukan surat keterangan langsung dari portal.</p>
          <a href="ajukan_surat.php" class="btn btn-primary btn-sm disabled">Belum BIsa</a>
        </div>
      </div>
    </div>

    <!-- Riwayat Surat -->
    <div class="col-12 col-md-6">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-clock-history"></i> Riwayat Surat</h5>
          <p class="card-text small text-muted">Cek status permohonan surat Anda.</p>
          <a href="riwayat_surat.php" class="btn btn-success btn-sm">Lihat Riwayat</a>
        </div>
      </div>
    </div>

    <!-- Kirim Pengaduan -->
    <div class="col-12 col-md-6">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-exclamation-circle"></i> Kirim Pengaduan</h5>
          <p class="card-text small text-muted">Laporkan masalah di lingkungan Anda.</p>
          <a href="kirim_pengaduan.php" class="btn btn-warning btn-sm">Kirim Pengaduan</a>
        </div>
      </div>
    </div>

    <!-- Riwayat Pengaduan -->
    <div class="col-12 col-md-6">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-list-check"></i> Status Pengaduan</h5>
          <p class="card-text small text-muted">Lihat status laporan Anda sebelumnya.</p>
          <a href="riwayat_pengaduan.php" class="btn btn-info btn-sm text-white">Lihat Status</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tambahkan Bootstrap Icon jika belum -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<?php include '../footer.php'; ?>