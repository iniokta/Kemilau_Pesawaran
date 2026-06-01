<?php
$currentPage = 'jelajahi';
$pageTitle = 'Jelajahi Wisata';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$kategoriFilter = $_GET['kategori'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'rating';

// Get categories for filter
$categories = $db->query("SELECT * FROM tb_kategori ORDER BY nama_kategori")->fetchAll();

// Build query
$conditions = ["d.status = 'aktif'"];
$params = [];

if (!empty($kategoriFilter)) {
    $conditions[] = "k.nama_kategori = ?";
    $params[] = $kategoriFilter;
}
if (!empty($search)) {
    $conditions[] = "(d.nama_destinasi LIKE ? OR d.deskripsi LIKE ? OR d.tags LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}

$orderBy = match($sort) {
    'harga' => 'd.harga_tiket ASC',
    'nama' => 'd.nama_destinasi ASC',
    'terbaru' => 'd.created_at DESC',
    default => 'd.rating DESC'
};

$where = implode(' AND ', $conditions);
$stmt = $db->prepare("SELECT d.*, k.nama_kategori, k.icon FROM tb_destinasi d JOIN tb_kategori k ON d.id_kategori = k.id_kategori WHERE $where ORDER BY $orderBy");
$stmt->execute($params);
$destinations = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

    <div class="page-header">
        <div class="container">
            <h1>🗺️ Jelajahi Wisata Pesawaran</h1>
            <p>Temukan destinasi wisata yang sempurna untukmu</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <!-- Search & Filter -->
            <form method="GET" style="margin-bottom:24px;">
                <div class="hero-search" style="max-width:100%;box-shadow:var(--shadow-md);">
                    <input type="text" name="search" placeholder="Cari destinasi..." value="<?= sanitize($search) ?>">
                    <select name="sort" style="border:none;outline:none;padding:10px;font-size:0.9rem;color:var(--text-muted);background:transparent;cursor:pointer;" onchange="this.form.submit()">
                        <option value="rating" <?= $sort==='rating'?'selected':'' ?>>⭐ Rating</option>
                        <option value="harga" <?= $sort==='harga'?'selected':'' ?>>💰 Harga</option>
                        <option value="nama" <?= $sort==='nama'?'selected':'' ?>>🔤 Nama</option>
                        <option value="terbaru" <?= $sort==='terbaru'?'selected':'' ?>>🆕 Terbaru</option>
                    </select>
                    <button type="submit"><i class="fas fa-search"></i> Cari</button>
                </div>
            </form>

            <div class="filter-bar reveal">
                <a href="<?= BASE_URL ?>/jelajahi.php" class="filter-btn <?= empty($kategoriFilter)?'active':'' ?>">Semua</a>
                <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE_URL ?>/jelajahi.php?kategori=<?= urlencode($cat['nama_kategori']) ?>&sort=<?= $sort ?>" class="filter-btn <?= $kategoriFilter===$cat['nama_kategori']?'active':'' ?>">
                    <?= $cat['icon'] ?> <?= sanitize($cat['nama_kategori']) ?>
                </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($destinations)): ?>
                <div style="text-align:center;padding:60px 0;">
                    <p style="font-size:3rem;margin-bottom:16px;">🔍</p>
                    <h3>Tidak ada destinasi ditemukan</h3>
                    <p style="color:var(--text-muted);margin-top:8px;">Coba ubah filter atau kata kunci pencarian</p>
                </div>
            <?php else: ?>
                <p style="color:var(--text-muted);margin-bottom:24px;"><?= count($destinations) ?> destinasi ditemukan</p>
                <div class="destinations-grid">
                    <?php foreach ($destinations as $i => $dest): ?>
                    <a href="<?= BASE_URL ?>/detail.php?slug=<?= $dest['slug'] ?>" class="dest-card reveal">
                        <div class="dest-card-img">
                            <img src="<?= getDestinationImage($dest['foto_utama']) ?>" alt="<?= sanitize($dest['nama_destinasi']) ?>" loading="lazy">
                            <span class="dest-card-badge"><?= $dest['icon'] ?> <?= sanitize($dest['nama_kategori']) ?></span>
                        </div>
                        <div class="dest-card-body">
                            <h3><?= sanitize($dest['nama_destinasi']) ?></h3>
                            <div class="dest-card-meta">
                                <span class="rating">⭐ <?= $dest['rating'] ?></span>
                                <span class="price">💰 <?= formatRupiah($dest['harga_tiket']) ?></span>
                            </div>
                            <p class="dest-card-desc"><?= truncate(sanitize($dest['deskripsi']), 100) ?></p>
                            <div class="dest-card-footer">
                                <span class="dest-card-location">📍 Kec. <?= sanitize($dest['kecamatan']) ?></span>
                                <span class="btn-detail">Detail →</span>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
