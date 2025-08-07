<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$menus = $conn->query("SELECT * FROM menus WHERE parent_id IS NULL");
?>

<h2>Tambah Menu Baru</h2>
<form action="menu_process.php" method="POST">
    <input type="hidden" name="aksi" value="tambah">
    <label>Nama Menu:</label><br>
    <input type="text" name="nama_menu" required><br>

    <label>Parent Menu:</label><br>
    <select name="parent_id">
        <option value="">-- Tidak Ada (Menu Utama) --</option>
        <?php while($menu = $menus->fetch_assoc()): ?>
            <option value="<?= $menu['id'] ?>"><?= $menu['nama_menu'] ?></option>
        <?php endwhile; ?>
    </select><br>

    <label>URL:</label><br>
    <input type="text" name="url"><br>

    <label>Urutan:</label><br>
    <input type="number" name="urutan" value="0"><br>

    <label>Aktif:</label>
    <input type="checkbox" name="is_active" checked><br><br>

    <button type="submit">Simpan</button>
</form>
