<?php
$adminPage = 'destinasi';
$pageTitle = 'Form Destinasi';

require_once __DIR__ . '/includes/header.php';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$dest = null;

if ($isEdit) {
    $stmt = $db->prepare("SELECT * FROM tb_destinasi WHERE id_destinasi = ?");
    $stmt->execute([$id]);
    $dest = $stmt->fetch();
    if (!$dest) redirect(BASE_URL . '/admin/destinasi.php');
    $pageTitle = 'Edit: ' . $dest['nama_destinasi'];
}

$categories = $db->query("SELECT * FROM tb_kategori ORDER BY nama_kategori")->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_kategori' => (int)$_POST['id_kategori'],
        'nama_destinasi' => trim($_POST['nama_destinasi']),
        'slug' => trim($_POST['slug'] ?: strtolower(str_replace(' ', '-', preg_replace('/[^a-zA-Z0-9\s]/', '', $_POST['nama_destinasi'])))),
        'deskripsi' => trim($_POST['deskripsi']),
        'harga_tiket' => (int)$_POST['harga_tiket'],
        'harga_parkir' => (int)$_POST['harga_parkir'],
        'jam_buka' => trim($_POST['jam_buka']),
        'hari_operasional' => trim($_POST['hari_operasional']),
        'alamat' => trim($_POST['alamat']),
        'kecamatan' => trim($_POST['kecamatan']),
        'koordinat_lat' => trim($_POST['koordinat_lat']),
        'koordinat_lng' => trim($_POST['koordinat_lng']),
        'rating' => (float)$_POST['rating'],
        'tags' => trim($_POST['tags']),
        'status' => $_POST['status'] ?? 'aktif',
    ];

    // Handle foto upload
    $fotoUtama = $dest['foto_utama'] ?? '';
    if (!empty($_FILES['foto_utama']['name'])) {
        $upload = uploadFile($_FILES['foto_utama'], UPLOAD_DIR . '/destinasi/', ['jpg','jpeg','png','webp']);
        if ($upload) $fotoUtama = $upload;
    }
    $data['foto_utama'] = $fotoUtama;

    if ($isEdit) {
        $sql = "UPDATE tb_destinasi SET id_kategori=?, nama_destinasi=?, slug=?, deskripsi=?, harga_tiket=?, harga_parkir=?, jam_buka=?, hari_operasional=?, alamat=?, kecamatan=?, koordinat_lat=?, koordinat_lng=?, rating=?, tags=?, status=?, foto_utama=? WHERE id_destinasi=?";
        $db->prepare($sql)->execute([...array_values($data), $id]);
        echo '<div class="alert alert-success">Destinasi berhasil diupdate!</div>';
        // Refresh data
        $stmt = $db->prepare("SELECT * FROM tb_destinasi WHERE id_destinasi = ?");
        $stmt->execute([$id]);
        $dest = $stmt->fetch();
    } else {
        $sql = "INSERT INTO tb_destinasi (id_kategori, nama_destinasi, slug, deskripsi, harga_tiket, harga_parkir, jam_buka, hari_operasional, alamat, kecamatan, koordinat_lat, koordinat_lng, rating, tags, status, foto_utama) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $db->prepare($sql)->execute(array_values($data));
        echo '<div class="alert alert-success">Destinasi berhasil ditambahkan!</div>';
        redirect(BASE_URL . '/admin/destinasi.php');
    }
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="fas fa-<?= $isEdit ? 'edit' : 'plus' ?>"></i> <?= $isEdit ? 'Edit Destinasi' : 'Tambah Destinasi Baru' ?></h3>
        <a href="<?= BASE_URL ?>/admin/destinasi.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="admin-card-body padded">
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Destinasi *</label>
                    <input type="text" name="nama_destinasi" value="<?= sanitize($dest['nama_destinasi'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Slug (auto-generate jika kosong)</label>
                    <input type="text" name="slug" value="<?= sanitize($dest['slug'] ?? '') ?>" placeholder="pantai-mutun">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id_kategori'] ?>" <?= ($dest['id_kategori'] ?? '') == $cat['id_kategori'] ? 'selected' : '' ?>>
                                <?= $cat['icon'] ?> <?= sanitize($cat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="aktif" <?= ($dest['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= ($dest['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi *</label>
                <textarea name="deskripsi" required><?= sanitize($dest['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" value="<?= $dest['harga_tiket'] ?? 0 ?>" min="0">
                </div>
                <div class="form-group">
                    <label>Harga Parkir (Rp)</label>
                    <input type="number" name="harga_parkir" value="<?= $dest['harga_parkir'] ?? 0 ?>" min="0">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jam Buka</label>
                    <input type="text" name="jam_buka" value="<?= sanitize($dest['jam_buka'] ?? '08:00-18:00') ?>" placeholder="08:00-18:00">
                </div>
                <div class="form-group">
                    <label>Hari Operasional</label>
                    <input type="text" name="hari_operasional" value="<?= sanitize($dest['hari_operasional'] ?? 'Senin - Minggu') ?>" placeholder="Senin - Minggu">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" value="<?= sanitize($dest['alamat'] ?? '') ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kecamatan</label>
                    <input type="text" name="kecamatan" value="<?= sanitize($dest['kecamatan'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Rating (0-5)</label>
                    <input type="number" name="rating" value="<?= $dest['rating'] ?? 0 ?>" min="0" max="5" step="0.1">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Koordinat Latitude</label>
                    <input type="text" name="koordinat_lat" value="<?= sanitize($dest['koordinat_lat'] ?? '') ?>" placeholder="-5.5401">
                </div>
                <div class="form-group">
                    <label>Koordinat Longitude</label>
                    <input type="text" name="koordinat_lng" value="<?= sanitize($dest['koordinat_lng'] ?? '') ?>" placeholder="105.2345">
                </div>
            </div>

            <div class="form-group">
                <label>Tags (pisahkan koma)</label>
                <input type="text" name="tags" value="<?= sanitize($dest['tags'] ?? '') ?>" placeholder="pantai, keluarga, murah, sunset">
            </div>

            <div class="form-group">
                <label>Foto Utama</label>
                <?php if (!empty($dest['foto_utama'])): ?>
                    <img src="<?= getDestinationImage($dest['foto_utama']) ?>" style="width:200px;border-radius:8px;margin-bottom:8px;">
                <?php endif; ?>
                <input type="file" name="foto_utama" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Simpan' ?> Destinasi</button>
                <a href="<?= BASE_URL ?>/admin/destinasi.php" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
