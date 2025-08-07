<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';
include '../header.php';

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Artikel & Pengumuman</h4>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-circle"></i> Tambah Baru
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th>Judul</th>
          <th>Tipe</th>
          <th>Utama</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['judul']) ?></td>
          <td><?= ucfirst($row['tipe']) ?></td>
          <td><?= $row['is_utama'] ? '✔️' : '' ?></td>
          <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
          <td>
            <button class="btn btn-sm btn-warning btn-edit-post" data-id="<?= $row['id'] ?>">Edit</button>
            <a href="post_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="post_process.php" method="POST" enctype="multipart/form-data" class="modal-content">
      <input type="hidden" name="aksi" value="tambah">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Artikel / Pengumuman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">Judul</label>
          <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Tipe</label>
          <select name="tipe" class="form-select">
            <option value="artikel">Artikel</option>
            <option value="pengumuman">Pengumuman</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">Isi</label>
          <textarea name="isi" id="ckeditorTambah" class="form-control" rows="6"></textarea>
        </div>
        <div class="mb-2">
          <label class="form-label">Gambar Thumbnail (opsional)</label>
          <input type="file" name="gambar" class="form-control">
        </div>
        <div class="form-check">
          <input type="checkbox" name="is_utama" id="is_utama" class="form-check-input">
          <label class="form-check-label" for="is_utama">Berita Utama?</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id="editContent">
      <div class="modal-body text-center py-4">
        <div class="spinner-border text-primary"></div>
      </div>
    </div>
  </div>
</div>

<!-- CKEditor Script -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
<script>
let editorTambah = null;
let editorEdit = null;

// Tambah Modal CKEditor
document.getElementById('modalTambah').addEventListener('shown.bs.modal', function () {
  const textarea = document.querySelector('#ckeditorTambah');

  if (editorTambah) {
    editorTambah.destroy().then(() => {
      ClassicEditor.create(textarea, {
        ckfinder: {
          uploadUrl: 'upload.php'
        }
      }).then(newEditor => editorTambah = newEditor);
    });
  } else {
    ClassicEditor.create(textarea, {
      ckfinder: {
        uploadUrl: 'upload.php'
      }
    }).then(newEditor => editorTambah = newEditor);
  }
});

// Edit Modal Handler
document.querySelectorAll('.btn-edit-post').forEach(btn => {
  btn.addEventListener('click', () => {
    const id = btn.dataset.id;
    const modal = new bootstrap.Modal(document.getElementById('modalEdit'));

    document.getElementById('editContent').innerHTML = '<div class="modal-body text-center py-4"><div class="spinner-border text-primary"></div></div>';

    fetch(`post_edit.php?id=${id}`)
      .then(res => res.text())
      .then(html => {
        document.getElementById('editContent').innerHTML = html;

        const isiEdit = document.querySelector('#ckeditorEdit');
        if (isiEdit) {
          if (editorEdit) {
            editorEdit.destroy().then(() => {
              ClassicEditor.create(isiEdit, {
                ckfinder: {
                  uploadUrl: 'upload.php'
                }
              }).then(newEditor => editorEdit = newEditor);
            });
          } else {
            ClassicEditor.create(isiEdit, {
              ckfinder: {
                uploadUrl: 'upload.php'
              }
            }).then(newEditor => editorEdit = newEditor);
          }
        }

        modal.show();
      });
  });
});
</script>


<?php include '../footer.php'; ?>
