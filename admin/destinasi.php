<?php
$adminPage = 'destinasi';
$pageTitle = 'Kelola Destinasi';

require_once __DIR__ . '/includes/header.php';
$db = getDB();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM tb_fasilitas WHERE id_destinasi = ?")->execute([$id]);
    $db->prepare("DELETE FROM tb_destinasi WHERE id_destinasi = ?")->execute([$id]);
    echo '<div class="alert alert-success">Destinasi berhasil dihapus.</div>';
}

// Handle status toggle
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $db->prepare("UPDATE tb_destinasi SET status = IF(status='aktif','nonaktif','aktif') WHERE id_destinasi = ?")->execute([$id]);
    redirect(BASE_URL . '/admin/destinasi.php');
}

$destinations = $db->query("SELECT d.*, k.nama_kategori FROM tb_destinasi d JOIN tb_kategori k ON d.id_kategori = k.id_kategori ORDER BY d.created_at DESC")->fetchAll();
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="fas fa-map-marked-alt"></i> Daftar Destinasi (<?= count($destinations) ?>)</h3>
        <a href="<?= BASE_URL ?>/admin/destinasi_form.php" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Destinasi</a>
    </div>
    <div class="admin-card-body">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Destinasi</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($destinations as $d): ?>
                <tr>
                    <td><img src="<?= getDestinationImage($d['foto_utama']) ?>" class="thumb" alt=""></td>
                    <td style="font-weight:600;"><?= sanitize($d['nama_destinasi']) ?></td>
                    <td><?= sanitize($d['nama_kategori']) ?></td>
                    <td><?= formatRupiah($d['harga_tiket']) ?></td>
                    <td>⭐ <?= $d['rating'] ?></td>
                    <td>
                        <a href="?toggle=<?= $d['id_destinasi'] ?>" class="badge <?= $d['status'] === 'aktif' ? 'badge-success' : 'badge-danger' ?>" style="cursor:pointer;text-decoration:none;">
                            <?= ucfirst($d['status']) ?>
                        </a>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="<?= BASE_URL ?>/admin/destinasi_form.php?id=<?= $d['id_destinasi'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                            <a href="?delete=<?= $d['id_destinasi'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus destinasi ini?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
