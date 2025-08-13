
<?php require_once './config/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Website Nagari Padang Tarok</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
</head>
<body>
  
<div class="container card-style">
<!-- Top Header -->
<div class="top-header">
  <div class="container-fluid d-flex justify-content-between align-items-center px-4">
    <div class="top-left">
    <img src="assets/img/agam.png" alt="Logo" class="logo">WEBSITE RESMI NAGARI PADANG TAROK
    </div>
    <div class="top-right">
      <i class="fas fa-clock me-2"></i> Rabu, 06 Agustus 2025
    </div>
  </div>
</div>

<nav class="main-nav">

<!-- Inside .main-nav before nav-left -->
<div class="hamburger" id="hamburger">
  <span></span>
  <span></span>
  <span></span>
</div>

  <ul class="nav-left">
    <li><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>

    <?php
    require_once './config/config.php';
    $menus = $conn->query("SELECT * FROM menus WHERE is_active = 1 AND parent_id IS NULL ORDER BY urutan ASC");
    while ($m = $menus->fetch_assoc()):
    ?>
      <li>
        <a href="page.php?slug=<?= urlencode($m['slug']) ?>"><?= htmlspecialchars($m['nama_menu']) ?></a>
        <?php
        $subs = $conn->query("SELECT * FROM menus WHERE parent_id = {$m['id']} AND is_active = 1 ORDER BY urutan");
        if ($subs->num_rows): ?>
          <ul>
            <?php while ($s = $subs->fetch_assoc()): ?>
              <li><a href="page.php?slug=<?= urlencode($s['slug']) ?>"><?= htmlspecialchars($s['nama_menu']) ?></a></li>
            <?php endwhile; ?>
          </ul>
        <?php endif; ?>
      </li>
    <?php endwhile; ?>
  </ul>

  <div class="nav-right">
    <a href="login.php" class="portal-btn">🔐 Portal</a>
  </div>
</nav>
