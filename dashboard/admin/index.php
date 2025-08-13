<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

if ($_SESSION['user']['role'] !== 'admin') {
    die("Akses ditolak");
}

include '../header.php';
?>

<div class="container mt-4">
  <h4 class="mb-3">Dashboard Admin</h4>
  <p>Halo, <?= htmlspecialchars($_SESSION['user']['nama']) ?> (<?= $_SESSION['user']['role'] ?>)</p>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Kelola Navigasi</h5>
          <a href="../menu/menu.php" class="btn btn-outline-primary">Kelola Menu</a>
        </div>
      </div>
    </div>

    <!-- Semua fitur operator -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Kelola Konten Website</h5>
          <a href="../konten/konten.php" class="btn btn-outline-success">Kelola Konten</a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Kelola Artikel & Pengumuman</h5>
          <a href="../konten/post.php" class="btn btn-outline-info">Kelola artikel dan pengumuman</a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Kelola Surat Warga</h5>
          <a href="../surat/" class="btn btn-outline-warning">Kelola Surat</a>
        </div>
      </div>
    </div>

    <div class="row g-3">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Kelola Aparatur</h5>
          <a href="./aparatur.php" class="btn btn-outline-primary">Kelola Aparatur</a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Kelola Pengaduan</h5>
          <a href="../pengaduan/" class="btn btn-outline-danger">Kelola Pengaduan</a>
        </div>
      </div>
    </div>

    <!-- Khusus admin -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Kelola User</h5>
          <a href="../user/user.php" class="btn btn-outline-dark">Kelola User</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
