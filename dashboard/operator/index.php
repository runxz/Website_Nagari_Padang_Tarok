<?php
require_once '../../includes/session.php';
if ($_SESSION['user']['role'] !== 'operator') {
    die("Akses khusus operator");
}
include '../header.php';
?>

<div class="container my-5">
  <h3 class="mb-4">Dashboard Operator</h3>
  <p>Halo, <strong><?= $_SESSION['user']['nama'] ?></strong></p>

  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <div class="col">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-layout-text-window me-2"></i>Konten Website</h5>
          <p class="card-text">Kelola konten seperti informasi dan halaman.</p>
          <a href="../konten/konten.php" class="btn btn-sm btn-primary">Kelola</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-newspaper me-2"></i>Artikel & Pengumuman</h5>
          <p class="card-text">Kelola berita dan pengumuman warga.</p>
          <a href="../konten/post.php" class="btn btn-sm btn-success">Kelola</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-envelope-paper me-2"></i>Surat Warga</h5>
          <p class="card-text">Tinjau dan ubah status permohonan surat.</p>
          <a href="../surat/" class="btn btn-sm btn-warning">Kelola</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-chat-left-dots me-2"></i>Pengaduan</h5>
          <p class="card-text">Kelola dan tanggapi pengaduan warga.</p>
          <a href="../pengaduan/" class="btn btn-sm btn-info">Kelola</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
