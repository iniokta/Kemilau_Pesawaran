<?php
$adminPage = 'kategori';
$pageTitle = 'Kelola Kategori';

require_once __DIR__ . '/includes/header.php';
$db = getDB();

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $nama = trim($_POST['nama_kategori']);
        $icon = trim($_POST['icon']);
        if ($nama) {
            $db->prepare("INSERT INTO tb_kategori (nama_kategori, icon) VALUES (?, ?)")->execute([$nama, $icon]);
            echo '<div class="alert alert-success">Kategori berhasil ditambahkan.</div>';
        }
    } elseif ($_POST['action'] === 'edit') {
        $id = (int)$_POST['id_kategori'];
        $nama = trim($_POST['nama_kategori']);
        $icon = trim($_POST['icon']);
        $db->prepare("UPDATE tb_kategori SET nama_kategori = ?, icon = ? WHERE id_kategori = ?")->execute([$nama, $icon, $id]);
        echo '<div class="alert alert-success">Kategori berhasil diupdate.</div>';
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $check = $db->prepare("SELECT COUNT(*) FROM tb_destinasi WHERE id_kategori = ?");
    $check->execute([$id]);
    if ($check->fetchColumn() > 0) {
        echo '<div class="alert alert-error">Tidak bisa hapus kategori yang masih memiliki destinasi.</div>';
    } else {
        $db->prepare("DELETE FROM tb_kategori WHERE id_kategori = ?")->execute([$id]);
        echo '<div class="alert alert-success">Kategori berhasil dihapus.</div>';
    }
}

$categories = $db->query("SELECT k.*, COUNT(d.id_destinasi) as total FROM tb_kategori k LEFT JOIN tb_destinasi d ON k.id_kategori = d.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori")->fetchAll();
?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <!-- List -->
    <div class="admin-card">
        <div class="admin-card-header"><h3><i class="fas fa-folder"></i> Daftar Kategori</h3></div>
        <div class="admin-card-body">
            <table class="admin-table">
                <thead><tr><th>Icon</th><th>Nama</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td style="font-size:1.5rem;"><?= $cat['icon'] ?></td>
                    <td style="font-weight:600;"><?= sanitize($cat['nama_kategori']) ?></td>
                    <td><?= $cat['total'] ?> destinasi</td>
                    <td>
                        <div class="actions">
                            <button class="btn-edit" onclick="editKategori(<?= $cat['id_kategori'] ?>,'<?= sanitize($cat['nama_kategori']) ?>','<?= $cat['icon'] ?>')"><i class="fas fa-edit"></i></button>
                            <a href="?delete=<?= $cat['id_kategori'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Form -->
    <div class="admin-card">
        <div class="admin-card-header"><h3 id="formTitle"><i class="fas fa-plus"></i> Tambah Kategori</h3></div>
        <div class="admin-card-body padded">
            <form method="POST" class="admin-form" id="kategoriForm">
                <input type="hidden" name="action" value="add" id="formAction">
                <input type="hidden" name="id_kategori" value="" id="formId">
                <div class="form-group">
                    <label>Icon (Emoji)</label>
                    <input type="text" name="icon" id="formIcon" placeholder="🏖️" required>
                </div>
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="formNama" placeholder="Pantai" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-outline" onclick="resetForm()">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editKategori(id, nama, icon) {
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formId').value = id;
    document.getElementById('formNama').value = nama;
    document.getElementById('formIcon').value = icon;
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Kategori';
}
function resetForm() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('formId').value = '';
    document.getElementById('formNama').value = '';
    document.getElementById('formIcon').value = '';
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus"></i> Tambah Kategori';
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
