<?php
require_once './config/config.php';
$id = $_GET['id'] ?? 0;

$q = $conn->prepare("SELECT * FROM posts WHERE id = ? AND tipe = 'artikel'");
$q->bind_param("i", $id);
$q->execute();
$result = $q->get_result();
$data = $result->fetch_assoc();

if (!$data) {
  die("Artikel tidak ditemukan.");
}

include 'header.php';
?>

<div class="container mt-4 mb-5" style="max-width: 850px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <h2 class="mb-1"><?= htmlspecialchars($data['judul']) ?></h2>
      <p class="text-muted mb-3 small">
        <?= date('d F Y', strtotime($data['created_at'])) ?> |
        <?=  'Operator Nagari' ?>
      </p>

      <?php if ($data['gambar']): ?>
        <img src="./uploads/<?= htmlspecialchars($data['gambar']) ?>" alt="<?= htmlspecialchars($data['judul']) ?>"
             class="img-fluid rounded mb-4 w-100" style="max-height: 400px; object-fit: cover;">
      <?php endif; ?>

      <div class="content" style="line-height: 1.8; font-size: 1.05em;">
        <?= $data['isi'] ?>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
