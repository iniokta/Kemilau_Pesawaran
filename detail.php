<?php
$currentPage = 'detail';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$slug = $_GET['slug'] ?? '';

if (empty($slug)) { redirect(BASE_URL . '/jelajahi.php'); }

$stmt = $db->prepare("SELECT d.*, k.nama_kategori, k.icon FROM tb_destinasi d JOIN tb_kategori k ON d.id_kategori = k.id_kategori WHERE d.slug = ? AND d.status='aktif'");
$stmt->execute([$slug]);
$dest = $stmt->fetch();

if (!$dest) { redirect(BASE_URL . '/jelajahi.php'); }

$pageTitle = $dest['nama_destinasi'];
$pageDescription = truncate($dest['deskripsi'], 160);

// Fasilitas
$fasilitas = $db->prepare("SELECT * FROM tb_fasilitas WHERE id_destinasi = ?");
$fasilitas->execute([$dest['id_destinasi']]);
$fasilitas = $fasilitas->fetchAll();

// Related
$related = $db->prepare("SELECT d.*, k.nama_kategori, k.icon FROM tb_destinasi d JOIN tb_kategori k ON d.id_kategori = k.id_kategori WHERE d.id_kategori = ? AND d.id_destinasi != ? AND d.status='aktif' ORDER BY d.rating DESC LIMIT 4");
$related->execute([$dest['id_kategori'], $dest['id_destinasi']]);
$related = $related->fetchAll();

$mapsUrl = '';
if ($dest['koordinat_lat'] && $dest['koordinat_lng']) {
    $mapsUrl = "https://www.google.com/maps?q={$dest['koordinat_lat']},{$dest['koordinat_lng']}";
}

include __DIR__ . '/includes/header.php';
?>

    <div class="detail-hero">
        <img src="<?= getDestinationImage($dest['foto_utama']) ?>" alt="<?= sanitize($dest['nama_destinasi']) ?>">
        <div class="detail-hero-overlay"></div>
    </div>

    <section class="detail-content">
        <div class="container">
            <div style="margin-bottom:8px;">
                <a href="<?= BASE_URL ?>/jelajahi.php" style="color:var(--primary-light);font-size:0.9rem;"><i class="fas fa-arrow-left"></i> Kembali ke Jelajahi</a>
            </div>
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:8px;">
                <span class="dest-card-badge" style="position:static;"><?= $dest['icon'] ?> <?= sanitize($dest['nama_kategori']) ?></span>
                <span style="color:var(--accent);font-weight:600;">⭐ <?= $dest['rating'] ?>/5</span>
            </div>
            <h1 style="margin-bottom:20px;"><?= sanitize($dest['nama_destinasi']) ?></h1>

            <div class="detail-info-grid">
                <div>
                    <div class="info-card" style="margin-bottom:24px;">
                        <h4>📝 Deskripsi</h4>
                        <p style="color:var(--text-muted);line-height:1.8;"><?= nl2br(sanitize($dest['deskripsi'])) ?></p>
                    </div>

                    <?php if (!empty($fasilitas)): ?>
                    <div class="info-card">
                        <h4>🏷️ Fasilitas</h4>
                        <div class="facility-grid">
                            <?php foreach ($fasilitas as $f): ?>
                            <div class="facility-item">
                                <span class="icon"><?= $f['icon'] ?></span>
                                <div>
                                    <strong><?= sanitize($f['nama_fasilitas']) ?></strong>
                                    <?php if ($f['keterangan']): ?><br><small style="color:var(--text-muted);"><?= sanitize($f['keterangan']) ?></small><?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div>
                    <div class="info-card" style="margin-bottom:16px;">
                        <h4>💰 Informasi Harga</h4>
                        <div class="info-card-item"><span>Tiket Masuk</span><strong><?= formatRupiah($dest['harga_tiket']) ?></strong></div>
                        <div class="info-card-item"><span>Parkir</span><strong><?= formatRupiah($dest['harga_parkir']) ?></strong></div>
                    </div>
                    <div class="info-card" style="margin-bottom:16px;">
                        <h4>⏰ Jam Operasional</h4>
                        <div class="info-card-item"><span>Jam Buka</span><strong><?= sanitize($dest['jam_buka']) ?></strong></div>
                        <div class="info-card-item"><span>Hari</span><strong><?= sanitize($dest['hari_operasional']) ?></strong></div>
                    </div>
                    <div class="info-card" style="margin-bottom:16px;">
                        <h4>📍 Lokasi</h4>
                        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:12px;"><?= sanitize($dest['alamat']) ?>, Kec. <?= sanitize($dest['kecamatan']) ?></p>
                        <?php if ($mapsUrl): ?>
                        <a href="<?= $mapsUrl ?>" target="_blank" class="btn btn-primary" style="width:100%;justify-content:center;">
                            <i class="fas fa-map-marker-alt"></i> Buka Google Maps
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($related)): ?>
            <div style="margin-top:60px;">
                <h2 style="margin-bottom:24px;">Wisata Serupa</h2>
                <div class="destinations-grid">
                    <?php foreach ($related as $r): ?>
                    <a href="<?= BASE_URL ?>/detail.php?slug=<?= $r['slug'] ?>" class="dest-card">
                        <div class="dest-card-img">
                            <img src="<?= getDestinationImage($r['foto_utama']) ?>" alt="<?= sanitize($r['nama_destinasi']) ?>" loading="lazy">
                            <span class="dest-card-badge"><?= $r['icon'] ?> <?= sanitize($r['nama_kategori']) ?></span>
                        </div>
                        <div class="dest-card-body">
                            <h3><?= sanitize($r['nama_destinasi']) ?></h3>
                            <div class="dest-card-meta">
                                <span class="rating">⭐ <?= $r['rating'] ?></span>
                                <span class="price">💰 <?= formatRupiah($r['harga_tiket']) ?></span>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
