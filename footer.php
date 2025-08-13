
<script>
document.querySelector(".carousel-nav.left").addEventListener("click", () => {
    document.getElementById("pengumuman-carousel").scrollBy({
        left: -300,
        behavior: "smooth"
    });
});
document.querySelector(".carousel-nav.right").addEventListener("click", () => {
    document.getElementById("pengumuman-carousel").scrollBy({
        left: 300,
        behavior: "smooth"
    });
});
</script>
<!-- Bootstrap 5.3 JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const today = new Date();
  const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

  const d = `${days[today.getDay()]}, ${String(today.getDate()).padStart(2, '0')} ${months[today.getMonth()]} ${today.getFullYear()}`;
  document.querySelector('.top-right').innerHTML = `<i class="fas fa-clock me-2"></i> ${d}`;
</script>
<script>
  document.getElementById('hamburger').addEventListener('click', function () {
    document.querySelector('.nav-left').classList.toggle('active');
  });
</script>

<footer>
    <hr>
    <p>&copy; <?= date('Y') ?> Sistem Informasi Nagari</p>
</footer>
</div>
</body>

