<?php
require_once './config/config.php';
include 'header.php';

$slug = $_GET['slug'] ?? '';
$menu = $conn->query("SELECT * FROM menus WHERE slug = '$slug' AND is_active = 1")->fetch_assoc();

if (!$menu) {
    echo "<div class='container mt-4'><h2>Halaman tidak ditemukan</h2></div>";
    include 'footer.php';
    exit;
}

$konten = $conn->query("SELECT * FROM contents WHERE menu_id = {$menu['id']} ORDER BY created_at DESC");
?>

<div class="container mt-4 mb-5" style="max-width: 850px;">
  <h2 class="mb-4 section-title"><?= htmlspecialchars($menu['nama_menu']) ?></h2>

  <?php if ($konten->num_rows == 0): ?>
    <div class="alert alert-info">Belum ada konten.</div>
  <?php else: ?>
    <?php while ($k = $konten->fetch_assoc()): ?>
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
          <h3 class="mb-2"><?= htmlspecialchars($k['judul']) ?></h3>
          <p class="text-muted mb-3"><?= date('d F Y', strtotime($k['created_at'])) ?></p>

          <?php if ($k['gambar']): ?>
            <img src="./uploads/<?= $k['gambar'] ?>" alt="<?= $k['judul'] ?>" class="img-fluid rounded mb-4" style="object-fit: cover; max-height: 400px; width: 100%;">
          <?php endif; ?>

          <div style="line-height: 1.8; font-size: 1.05em;">
            <?= $k['isi'] ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>
  <?php include 'footer.php'; ?>
</div>


