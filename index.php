<?php
$currentPage = 'home';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Fetch categories
$db = getDB();
$categories = $db->query("SELECT k.*, COUNT(d.id_destinasi) as total FROM tb_kategori k LEFT JOIN tb_destinasi d ON k.id_kategori = d.id_kategori AND d.status='aktif' GROUP BY k.id_kategori ORDER BY total DESC")->fetchAll();

// Fetch featured destinations
$featured = $db->query("SELECT d.*, k.nama_kategori, k.icon FROM tb_destinasi d JOIN tb_kategori k ON d.id_kategori = k.id_kategori WHERE d.status='aktif' ORDER BY d.rating DESC LIMIT 8")->fetchAll();

// Stats
$totalDest = $db->query("SELECT COUNT(*) FROM tb_destinasi WHERE status='aktif'")->fetchColumn();
$totalKat = $db->query("SELECT COUNT(*) FROM tb_kategori")->fetchColumn();

include __DIR__ . '/includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        <div class="hero-content">
            <div class="hero-badge">✨ Kemilau Pesawaran — Smart Tourism</div>
            <h1>Jelajahi Pesawaran<br>dengan <span class="highlight">Kata-Katamu</span></h1>
            <p>Temukan destinasi wisata terbaik di Kabupaten Pesawaran melalui percakapan. Cukup ketik apa yang kamu cari!</p>
            <div class="hero-search">
                <input type="text" id="heroSearchInput" placeholder='Coba: "pantai murah di Pesawaran"'>
                <button id="heroSearchBtn"><i class="fas fa-search"></i> Cari</button>
            </div>
            <div class="hero-tags">
                <span class="hero-tag">🏖️ Pantai</span>
                <span class="hero-tag">💧 Air Terjun</span>
                <span class="hero-tag">🤿 Snorkeling</span>
                <span class="hero-tag">📸 Spot Foto</span>
                <span class="hero-tag">🍽️ Kuliner</span>
                <span class="hero-tag">🌿 Alam</span>
            </div>
        </div>
        <div class="hero-wave">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#0A0E1A" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L0,120Z"></path>
            </svg>
        </div>
    </section>

    <!-- Kategori Populer -->
    <section class="section" id="kategori">
        <div class="container">
            <div class="section-header reveal">
                <div class="label">✨ Kategori</div>
                <h2>Jelajahi Berdasarkan Kategori</h2>
                <p>Pilih kategori wisata yang kamu minati</p>
            </div>
            <div class="categories-grid">
                <?php foreach ($categories as $i => $cat): ?>
                <a href="<?= BASE_URL ?>/jelajahi.php?kategori=<?= urlencode($cat['nama_kategori']) ?>" class="category-card reveal reveal-delay-<?= ($i % 4) + 1 ?>">
                    <span class="icon"><?= $cat['icon'] ?></span>
                    <div class="name"><?= sanitize($cat['nama_kategori']) ?></div>
                    <div class="count"><?= $cat['total'] ?> destinasi</div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Destinasi Unggulan -->
    <section class="section" style="background: var(--surface);" id="destinasi">
        <div class="container">
            <div class="section-header reveal">
                <div class="label">⭐ Unggulan</div>
                <h2>Destinasi Populer</h2>
                <p>Destinasi wisata dengan rating tertinggi di Pesawaran</p>
            </div>
            <div class="destinations-grid">
                <?php foreach ($featured as $i => $dest): ?>
                <a href="<?= BASE_URL ?>/detail.php?slug=<?= $dest['slug'] ?>" class="dest-card reveal reveal-delay-<?= ($i % 4) + 1 ?>">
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
            <div style="text-align:center;margin-top:40px;" class="reveal">
                <a href="<?= BASE_URL ?>/jelajahi.php" class="btn btn-primary btn-lg">Lihat Semua Destinasi <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item reveal">
                    <div class="number" data-count="<?= $totalDest ?>" data-suffix="+">0</div>
                    <div class="label">Destinasi Wisata</div>
                </div>
                <div class="stat-item reveal reveal-delay-1">
                    <div class="number" data-count="<?= $totalKat ?>">0</div>
                    <div class="label">Kategori Wisata</div>
                </div>
                <div class="stat-item reveal reveal-delay-2">
                    <div class="number" data-count="50000" data-suffix="+">0</div>
                    <div class="label">Wisatawan/Tahun</div>
                </div>
                <div class="stat-item reveal reveal-delay-3">
                    <div class="number" data-count="4" data-prefix="" data-suffix=".5">0</div>
                    <div class="label">Rating Rata-rata</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section" style="text-align:center;">
        <div class="container reveal">
            <h2 style="margin-bottom:16px;">Siap Menjelajahi Pesawaran? 🌴</h2>
            <p style="color:var(--text-muted);margin-bottom:32px;font-size:1.1rem;">Tanyakan langsung ke chatbot kami dan temukan destinasi impianmu</p>
            <button class="btn btn-accent btn-lg" onclick="ChatBot.open()">💬 Mulai Chat Sekarang</button>
        </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
