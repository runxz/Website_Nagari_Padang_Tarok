<?php require_once '../../includes/session.php'; ?>
<h2>Tambah Artikel / Pengumuman</h2>
<form action="post_process.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="aksi" value="tambah">

    <label>Judul:</label><br>
    <input type="text" name="judul" required><br>

    <label>Tipe:</label><br>
    <select name="tipe">
        <option value="artikel">Artikel</option>
        <option value="pengumuman">Pengumuman</option>
    </select><br>

    <label>Isi:</label><br>
    <textarea name="isi" rows="6" cols="50" required></textarea><br>

    <label>Gambar Thumbnail(opsional):</label><br>
    <input type="file" name="gambar"><br>

    <label>Berita Utama?</label>
    <input type="checkbox" name="is_utama"><br><br>

    <button type="submit">Simpan</button>
</form>
