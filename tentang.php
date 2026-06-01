<?php
$currentPage = 'tentang';
$pageTitle = 'Tentang Wisata Pesawaran';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$totalDest = $db->query("SELECT COUNT(*) FROM tb_destinasi WHERE status='aktif'")->fetchColumn();
$totalKat = $db->query("SELECT COUNT(*) FROM tb_kategori")->fetchColumn();

include __DIR__ . '/includes/header.php';
?>

    <div class="page-header">
        <div class="container">
            <h1>🌊 Tentang Wisata Pesawaran</h1>
            <p>Surga tersembunyi di pesisir Lampung yang menunggu untuk dijelajahi</p>
        </div>
    </div>

    <!-- Tentang Pesawaran -->
    <section class="about-section section">
        <div class="container">
            <div class="about-grid reveal">
                <div class="about-text">
                    <h3>🏝️ Kabupaten Pesawaran</h3>
                    <p>Kabupaten Pesawaran merupakan salah satu kabupaten di Provinsi Lampung yang terletak di pesisir barat Teluk Lampung. Dengan luas wilayah sekitar 2.243,51 km², kabupaten ini menyimpan kekayaan alam bahari yang luar biasa.</p>
                    <p>Dikenal sebagai <strong>"Surga Tersembunyi di Pesisir Lampung"</strong>, Pesawaran menawarkan pantai-pantai berpasir putih, pulau-pulau eksotis, terumbu karang yang masih alami, air terjun pegunungan, hingga hutan mangrove yang terjaga.</p>
                    <p>Dengan akses yang mudah dari Bandar Lampung (hanya 30-60 menit perjalanan), Pesawaran menjadi destinasi favorit baik wisatawan lokal maupun luar daerah untuk berlibur di akhir pekan.</p>
                </div>
                <div style="border-radius:var(--radius-xl);height:350px;overflow:hidden;">
                    <img src="<?= BASE_URL ?>/assets/img/destinations/pesawaran-overview.jpg" alt="Pesawaran" style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Wisata -->
    <section class="section" style="background:var(--surface);">
        <div class="container">
            <div class="section-header reveal">
                <div class="label">✨ Keunggulan</div>
                <h2>Mengapa Harus Ke Pesawaran?</h2>
                <p>Pesawaran punya segalanya untuk liburan sempurna</p>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;" class="reveal">
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">🏖️</div>
                    <h4>Pantai Eksotis</h4>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Pantai berpasir putih dengan air laut jernih kebiruan. Mulai dari Pantai Mutun, Sari Ringgung, Klara, hingga pantai-pantai tersembunyi yang belum banyak dikunjungi.</p>
                </div>
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">🤿</div>
                    <h4>Snorkeling & Diving Terbaik</h4>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Pulau Pahawang terkenal sebagai spot snorkeling terbaik di Lampung dengan terumbu karang yang masih pristine dan keanekaragaman biota laut yang menakjubkan.</p>
                </div>
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">🏝️</div>
                    <h4>Pulau-Pulau Indah</h4>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Jelajahi gugusan pulau-pulau kecil seperti Pulau Tangkil, Pulau Legundi, Pulau Tegal Mas, masing-masing dengan keunikan dan pesonanya tersendiri.</p>
                </div>
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">💧</div>
                    <h4>Air Terjun Pegunungan</h4>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Bagi pecinta alam, nikmati kesejukan air terjun Way Lalaan dan Curug Tinggi yang tersembunyi di balik hutan tropis pegunungan Pesawaran.</p>
                </div>
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">🍽️</div>
                    <h4>Kuliner Seafood Segar</h4>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Nikmati ikan bakar segar langsung dari nelayan lokal, kerang, udang, dan aneka seafood dengan bumbu khas Lampung yang menggugah selera.</p>
                </div>
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">💰</div>
                    <h4>Harga Terjangkau</h4>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Wisata berkualitas tidak harus mahal. Sebagian besar destinasi di Pesawaran memiliki harga tiket yang sangat ramah di kantong, mulai Rp 5.000 saja.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinasi Unggulan -->
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div class="label">⭐ Destinasi Unggulan</div>
                <h2>Wajib Dikunjungi di Pesawaran</h2>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;" class="reveal">
                <div class="info-card" style="padding:0;overflow:hidden;">
                    <div style="height:180px;overflow:hidden;"><img src="<?= BASE_URL ?>/assets/img/destinations/pahawang.jpg" alt="Pahawang" style="width:100%;height:100%;object-fit:cover;"></div>
                    <div style="padding:20px;">
                        <h4>🤿 Pulau Pahawang</h4>
                        <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Surga snorkeling terbaik di Lampung. Terumbu karang warna-warni bisa dilihat langsung dari permukaan air yang jernih. Cocok untuk pemula maupun profesional.</p>
                    </div>
                </div>
                <div class="info-card" style="padding:0;overflow:hidden;">
                    <div style="height:180px;overflow:hidden;"><img src="<?= BASE_URL ?>/assets/img/destinations/pantai-mutun.jpg" alt="Pantai Mutun" style="width:100%;height:100%;object-fit:cover;"></div>
                    <div style="padding:20px;">
                        <h4>🏖️ Pantai Mutun</h4>
                        <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Pantai terpopuler di Pesawaran dengan fasilitas lengkap. Cocok untuk wisata keluarga dengan berbagai wahana air seperti banana boat dan jet ski.</p>
                    </div>
                </div>
                <div class="info-card" style="padding:0;overflow:hidden;">
                    <div style="height:180px;overflow:hidden;"><img src="<?= BASE_URL ?>/assets/img/destinations/pantai-sari-ringgung.jpg" alt="Sari Ringgung" style="width:100%;height:100%;object-fit:cover;"></div>
                    <div style="padding:20px;">
                        <h4>📸 Pantai Sari Ringgung</h4>
                        <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Terkenal dengan jembatan cinta yang instagramable. Pemandangan laut biru dengan background Gunung Rajabasa menjadikannya spot foto terbaik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kerjasama -->
    <section class="section" style="background:var(--surface);">
        <div class="container">
            <div class="section-header reveal">
                <div class="label">🤝 Kerjasama</div>
                <h2>Dikembangkan Bersama</h2>
                <p>Program ini merupakan hasil kolaborasi untuk memajukan pariwisata Kabupaten Pesawaran</p>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;max-width:700px;margin:0 auto;" class="reveal">
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">🎓</div>
                    <h4>Universitas Teknokrat Indonesia</h4>
                    <p style="color:var(--text-muted);font-size:0.85rem;line-height:1.7;margin-top:8px;">Perguruan tinggi unggulan di Lampung yang berkontribusi dalam pengembangan teknologi informasi untuk pariwisata</p>
                </div>
                <div class="info-card" style="text-align:center;padding:32px;">
                    <div style="font-size:3rem;margin-bottom:12px;">🏛️</div>
                    <h4>Dinas Pariwisata Kab. Pesawaran</h4>
                    <p style="color:var(--text-muted);font-size:0.85rem;line-height:1.7;margin-top:8px;">Lembaga pemerintah daerah yang bertanggung jawab dalam pengembangan dan promosi destinasi wisata Pesawaran</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Akses -->
    <section class="section">
        <div class="container">
            <div class="about-grid reveal">
                <div style="border-radius:var(--radius-xl);height:300px;overflow:hidden;">
                    <img src="<?= BASE_URL ?>/assets/img/destinations/pantai-ketang.jpg" alt="Sunset Pesawaran" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="about-text">
                    <h3>📍 Cara Menuju Pesawaran</h3>
                    <p>Kabupaten Pesawaran sangat mudah diakses dari berbagai arah:</p>
                    <ul style="margin-top:16px;display:grid;gap:12px;">
                        <li style="display:flex;align-items:flex-start;gap:10px;">
                            <span style="font-size:1.2rem;">🚗</span>
                            <div><strong>Dari Bandar Lampung</strong><br><span style="color:var(--text-muted);font-size:0.9rem;">30-60 menit via Jalan Raya Padang Cermin</span></div>
                        </li>
                        <li style="display:flex;align-items:flex-start;gap:10px;">
                            <span style="font-size:1.2rem;">✈️</span>
                            <div><strong>Dari Bandara Radin Inten II</strong><br><span style="color:var(--text-muted);font-size:0.9rem;">1-1.5 jam perjalanan darat ke destinasi wisata</span></div>
                        </li>
                        <li style="display:flex;align-items:flex-start;gap:10px;">
                            <span style="font-size:1.2rem;">🚌</span>
                            <div><strong>Transportasi Umum</strong><br><span style="color:var(--text-muted);font-size:0.9rem;">Tersedia angkutan kota dan ojek online dari Bandar Lampung</span></div>
                        </li>
                        <li style="display:flex;align-items:flex-start;gap:10px;">
                            <span style="font-size:1.2rem;">⛴️</span>
                            <div><strong>Ke Pulau-Pulau</strong><br><span style="color:var(--text-muted);font-size:0.9rem;">Perahu dari dermaga Pantai Mutun atau Ketang (15-45 menit)</span></div>
                        </li>
                    </ul>
                </div>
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
                    <div class="number" data-count="11">0</div>
                    <div class="label">Kecamatan</div>
                </div>
                <div class="stat-item reveal reveal-delay-3">
                    <div class="number" data-count="2243">0</div>
                    <div class="label">km² Luas Wilayah</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section" style="text-align:center;">
        <div class="container reveal">
            <h2 style="margin-bottom:16px;">Siap Menjelajahi Pesawaran? 🌴</h2>
            <p style="color:var(--text-muted);margin-bottom:32px;font-size:1.1rem;">Tanyakan langsung ke chatbot kami dan temukan destinasi impianmu</p>
            <a href="<?= BASE_URL ?>/jelajahi.php" class="btn btn-primary btn-lg" style="margin-right:12px;">🗺️ Jelajahi Wisata</a>
            <button class="btn btn-outline btn-lg" onclick="ChatBot.open()">💬 Tanya Chatbot</button>
        </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
