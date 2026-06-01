    <!-- Chatbot Widget -->
    <?php include __DIR__ . '/chatbot_widget.php'; ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <img src="<?= BASE_URL ?>/assets/img/logo-kemilau.png" alt="Kemilau Pesawaran">
                        <h4>Kemilau Pesawaran</h4>
                    </div>
                    <p>Temukan destinasi wisata terbaik di Kabupaten Pesawaran melalui percakapan. Cukup ketik apa yang kamu cari, AI kami siap membantu!</p>
                </div>
                <div class="footer-links">
                    <h4>Menu</h4>
                    <a href="<?= BASE_URL ?>">Beranda</a>
                    <a href="<?= BASE_URL ?>/jelajahi.php">Jelajahi Wisata</a>
                    <a href="<?= BASE_URL ?>/tentang.php">Tentang</a>
                </div>
                <div class="footer-links">
                    <h4>Kategori</h4>
                    <a href="<?= BASE_URL ?>/jelajahi.php?kategori=Pantai">🏖️ Pantai</a>
                    <a href="<?= BASE_URL ?>/jelajahi.php?kategori=Air+Terjun">💧 Air Terjun</a>
                    <a href="<?= BASE_URL ?>/jelajahi.php?kategori=Pulau">🏝️ Pulau</a>
                    <a href="<?= BASE_URL ?>/jelajahi.php?kategori=Kuliner">🍽️ Kuliner</a>
                </div>
                <div class="footer-collab">
                    <p>Program ini dikembangkan atas kerjasama:</p>
                    <div class="collab-names">Universitas Teknokrat Indonesia &times; Dinas Pariwisata Kabupaten Pesawaran</div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Kemilau Pesawaran &mdash; Universitas Teknokrat Indonesia &times; Dinas Pariwisata Kab. Pesawaran</p>
            </div>
        </div>
    </footer>

    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/chatbot.js"></script>
</body>
</html>
