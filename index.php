<head>
  <meta charset="UTF-8">
  <title>Website Nagari Padang Tarok</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container card-style">
<?php include 'header.php'; ?>
<?php require_once './config/config.php'; ?>
<style>
  .container {
  width: 100%;
  max-width: 1140px;
  padding-left: 15px;
  padding-right: 15px;
  margin-left: auto;
  margin-right: auto;
  position: relative;
  z-index: 1;
  background-color: transparent;
}

.container.card-style {
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  padding: 20px;
}

</style>

<div class="hero">
  <div class="container">
    <h1>Nagari Padang Tarok</h1>
    <p>Kec. Baso, Kab. Agam, Provinsi Sumatera Barat</p>
  </div>
</div>
</div>

<!-- CONTAINER -->
<div class="container my-4">

  <div class="row">
    <!-- Main Konten -->
    <div class="col-lg-8 col-md-12 mb-4">
      <div class="section-title">Pengumuman Warga</div>

      <div id="pengumumanCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
          <?php
          $pengumuman = $conn->query("SELECT * FROM posts WHERE tipe='pengumuman' ORDER BY created_at DESC LIMIT 5");
          $first = true;
          while($p = $pengumuman->fetch_assoc()):
          ?>
<div class="carousel-item <?= $first ? 'active' : '' ?>">
  <div class="position-relative" 
       style="cursor:pointer" 
       data-bs-toggle="modal" 
       data-bs-target="#modalPengumuman" 
       data-title="<?= htmlspecialchars($p['judul']) ?>" 
       data-isi="<?= htmlspecialchars($p['isi']) ?>" 
       data-img="<?= $p['gambar'] ? './uploads/' . $p['gambar'] : '' ?>">

    <?php if ($p['gambar']): ?>
      <img src="./uploads/<?= $p['gambar'] ?>" class="d-block w-100" style="height: 240px; object-fit: cover;" alt="...">
    <?php endif; ?>

    <div class="custom-carousel-caption">
      <h5><?= $p['judul'] ?></h5>
    </div>
  </div>
</div>
<?php $first = false; endwhile; ?>
<!-- Modal Pengumuman -->
<div class="modal fade" id="modalPengumuman" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 text-center shadow-lg bg-transparent">
      <div class="modal-body p-4 rounded-4 bg-dark bg-opacity-75 text-white">
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
        
        <h4 class="modal-title mb-3" id="pengumumanModalTitle"></h4>
        
        <img id="pengumumanModalImg" src="" class="img-fluid mb-3 rounded d-block mx-auto" style="display: none;" />

        <p id="pengumumanModalIsi" class="px-2" style="white-space: pre-line;"></p>
      </div>
    </div>
  </div>
</div>


        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#pengumumanCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#pengumumanCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>

      <div class="section-title">Artikel Terkini</div>
      <?php
      $artikel = $conn->query("SELECT * FROM posts WHERE tipe='artikel' ORDER BY created_at DESC LIMIT 2");
      while ($a = $artikel->fetch_assoc()):
      ?>
<div class="artikel-hcard">
  <div class="artikel-hcard-img">
    <img src="./uploads/<?= $a['gambar'] ?>" alt="<?= $a['judul'] ?>">
  </div>
  <div class="artikel-hcard-content">
    <h5><?= $a['judul'] ?></h5>
    <p><?= substr(strip_tags($a['isi']), 0, 140) . '...' ?></p>
    <div class="artikel-hcard-meta">
      <span><i class="bi bi-calendar-event"></i> <?= date('d F Y', strtotime($a['created_at'])) ?></span>
      <span><i class="bi bi-person"></i> <?= $a['penulis'] ?? 'Operator Desa' ?></span>
      <span><i class="bi bi-tag"></i> Artikel</span>
    </div>
    <a href="artikel.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-primary mt-2">Baca Selengkapnya</a>
  </div>
</div>


      <?php endwhile; ?>
    </div>


    <!-- Sidebar -->
<!-- Sidebar -->
<div class="col-lg-4 col-md-12">

<!-- Cari -->
<div class="mb-4">
<form method="GET" action="search.php">
  <input type="text" name="q" placeholder="Cari..." class="form-control">
</form>

</div>


  <!-- Peta -->
  <div class="mb-4">
    <div class="section-title">Peta Desa</div>
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d21302.838402311776!2d100.51540168007985!3d-0.26964392953156735!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd54992351341bf%3A0x72e49096e1614f20!2sPadang%20Tarok%2C%20Kec.%20Baso%2C%20Kabupaten%20Agam%2C%20Sumatera%20Barat!5e0!3m2!1sid!2sid!4v1754295312827!5m2!1sid!2sid" 
      width="100%" 
      height="200" 
      style="border:0;" 
      allowfullscreen="" 
      loading="lazy" 
      referrerpolicy="no-referrer-when-downgrade"
      class="w-100 rounded">
    </iframe>
  </div>

  <?php
$aparatur = $conn->query("SELECT * FROM aparatur ORDER BY urutan ASC");
?>

<section class="mt-5 mb-5">
  <div class="container">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h4 class="section-title text-center mb-4">
          <i class="fas fa-users"></i> APARATUR NAGARI
        </h4>

        <?php if ($aparatur->num_rows > 0): ?>
          <div id="aparaturCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3500">
            <div class="carousel-inner text-center">
              <?php
              $i = 0;
              while ($a = $aparatur->fetch_assoc()):
              ?>
                <div class="carousel-item <?= $i++ === 0 ? 'active' : '' ?>">
                  <div class="card mx-auto" style="max-width: 400px;">
                    <img src="uploads/<?= $a['foto'] ?>" alt="<?= $a['nama'] ?>" class="card-img-top img-fluid rounded-top" style="object-fit: cover; max-height: 420px;">
                    <div class="card-body text-center bg-light">
                      <h5 class="card-title text-danger mb-1"><?= strtoupper($a['nama']) ?></h5>
                      <p class="card-text text-muted"><?= strtoupper($a['jabatan']) ?></p>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#aparaturCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
              <span class="visually-hidden">Sebelumnya</span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#aparaturCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
              <span class="visually-hidden">Selanjutnya</span>
            </button>
          </div>
        <?php else: ?>
          <div class="alert alert-info text-center">Belum ada data aparatur.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

  

</div>


</div>
<script>
document.getElementById('modalPengumuman').addEventListener('show.bs.modal', function (event) {
  const trigger = event.relatedTarget;
  const title = trigger.getAttribute('data-title');
  const isi = trigger.getAttribute('data-isi');
  const img = trigger.getAttribute('data-img');

  document.getElementById('pengumumanModalTitle').innerText = title;
  document.getElementById('pengumumanModalIsi').innerText = isi;

  const imgEl = document.getElementById('pengumumanModalImg');
  if (img) {
    imgEl.src = img;
    imgEl.style.display = 'block';
  } else {
    imgEl.style.display = 'none';
  }
});
</script>


<?php include 'footer.php'; ?>
</div>