<?php
require_once './config/config.php';
include 'header.php';

$q = trim($_GET['q'] ?? '');

$results = [];
if ($q !== '') {
    $stmt = $conn->prepare("SELECT * FROM posts WHERE tipe = 'artikel' AND (judul LIKE CONCAT('%', ?, '%') OR isi LIKE CONCAT('%', ?, '%')) ORDER BY created_at DESC");
    $stmt->bind_param("ss", $q, $q);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<div class="container mt-4 mb-5" style="max-width: 850px;">
  <h2 class="mb-4 section-title">Hasil Pencarian</h2>

  <form class="mb-4" method="GET" action="search.php">
    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control" placeholder="Cari artikel...">
  </form>

  <?php if ($q === ''): ?>
    <div class="alert alert-info">Silakan masukkan kata kunci pencarian.</div>
  <?php elseif ($results->num_rows === 0): ?>
    <div class="alert alert-warning">Tidak ada hasil untuk <strong><?= htmlspecialchars($q) ?></strong></div>
  <?php else: ?>
    <?php while ($row = $results->fetch_assoc()): ?>
      <div class="artikel-card">
        <?php if ($row['gambar']): ?>
          <img src="./uploads/<?= $row['gambar'] ?>" alt="<?= $row['judul'] ?>">
        <?php endif; ?>
        <h4><?= htmlspecialchars($row['judul']) ?></h4>
        <p><?= strip_tags(substr($row['isi'], 0, 150)) ?>...</p>
        <a href="artikel.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary ms-3 mb-3">Baca Selengkapnya</a>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
