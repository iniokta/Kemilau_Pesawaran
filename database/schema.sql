-- ============================================
-- Kemilau Pesawaran - Database Schema + Realistic Data
-- ============================================

DROP DATABASE IF EXISTS pesawaran_smarttour;
CREATE DATABASE pesawaran_smarttour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pesawaran_smarttour;

CREATE TABLE tb_kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    icon VARCHAR(10),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tb_destinasi (
    id_destinasi INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_destinasi VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga_tiket INT DEFAULT 0,
    harga_parkir INT DEFAULT 0,
    alamat VARCHAR(255),
    kecamatan VARCHAR(50),
    koordinat_lat DECIMAL(10,8),
    koordinat_lng DECIMAL(11,8),
    foto_utama VARCHAR(255),
    rating DECIMAL(2,1) DEFAULT 0.0,
    jam_buka VARCHAR(50),
    hari_operasional VARCHAR(100),
    tags VARCHAR(255) DEFAULT '',
    slug VARCHAR(120) UNIQUE,
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES tb_kategori(id_kategori)
) ENGINE=InnoDB;

CREATE TABLE tb_fasilitas (
    id_fasilitas INT AUTO_INCREMENT PRIMARY KEY,
    id_destinasi INT NOT NULL,
    nama_fasilitas VARCHAR(50) NOT NULL,
    icon VARCHAR(10),
    keterangan VARCHAR(255),
    FOREIGN KEY (id_destinasi) REFERENCES tb_destinasi(id_destinasi) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tb_galeri_foto (
    id_foto INT AUTO_INCREMENT PRIMARY KEY,
    id_destinasi INT NOT NULL,
    url_foto VARCHAR(255) NOT NULL,
    keterangan VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_destinasi) REFERENCES tb_destinasi(id_destinasi) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tb_admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tb_chat_log (
    id_chat INT AUTO_INCREMENT PRIMARY KEY,
    user_message TEXT NOT NULL,
    bot_response TEXT,
    detected_intent VARCHAR(50),
    detected_keywords VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tb_kata_kunci (
    id_kata_kunci INT AUTO_INCREMENT PRIMARY KEY,
    intent VARCHAR(50) NOT NULL,
    kata_kunci VARCHAR(100) NOT NULL,
    bobot INT DEFAULT 1
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA
-- ============================================

INSERT INTO tb_admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Kemilau Pesawaran');

INSERT INTO tb_kategori (nama_kategori, icon, deskripsi) VALUES
('Pantai', '🏖️', 'Destinasi wisata pantai dan pesisir Kabupaten Pesawaran'),
('Air Terjun', '💧', 'Destinasi air terjun dan curug alami'),
('Pulau', '🏝️', 'Wisata pulau dan kepulauan eksotis'),
('Snorkeling & Diving', '🤿', 'Wisata bahari dan bawah laut'),
('Kuliner', '🍽️', 'Wisata kuliner khas Pesawaran dan Lampung'),
('Edukasi', '📚', 'Wisata pendidikan dan pengetahuan'),
('Budaya', '🎭', 'Wisata budaya dan sejarah Lampung'),
('Alam', '🌿', 'Wisata alam dan petualangan'),
('Spot Foto', '📸', 'Destinasi instagramable dan spot selfie');

INSERT INTO tb_destinasi (id_kategori, nama_destinasi, deskripsi, harga_tiket, harga_parkir, alamat, kecamatan, koordinat_lat, koordinat_lng, foto_utama, rating, jam_buka, hari_operasional, tags, slug) VALUES
(1,'Pantai Mutun','Pantai Mutun adalah pantai terpopuler di Pesawaran dengan pasir putih dan air jernih. Terletak di Teluk Lampung dengan pemandangan Pulau Tangkil di depannya. Tersedia wahana air seperti banana boat, jet ski, dan perahu wisata.',15000,5000,'Jl. Pantai Mutun, Sukajaya Lempasing','Padang Cermin',-5.56720,105.24560,'pantai-mutun.jpg',4.3,'08:00 - 18:00','Senin - Minggu','pantai,keluarga,fasilitas lengkap,pasir putih,banana boat','pantai-mutun'),
(1,'Pantai Ketang','Pantai Ketang menawarkan panorama sunset spektakuler dengan tebing karang yang eksotis. Suasana tenang dan alami menjadikannya tempat healing favorit warga Bandar Lampung.',10000,3000,'Desa Ketang','Punduh Pedada',-5.61230,105.19870,'pantai-ketang.jpg',4.5,'07:00 - 18:00','Senin - Minggu','pantai,sunset,healing,tebing karang,tenang','pantai-ketang'),
(1,'Pantai Sari Ringgung','Pantai Sari Ringgung terkenal dengan jembatan kayu panjang menuju gazebo di tengah laut dan terumbu karang yang indah. Salah satu ikon wisata Pesawaran.',20000,5000,'Desa Sidodadi','Padang Cermin',-5.57340,105.25670,'pantai-sari-ringgung.jpg',4.6,'08:00 - 17:00','Senin - Minggu','pantai,jembatan cinta,instagramable,terumbu karang,foto','pantai-sari-ringgung'),
(1,'Pantai Klara','Pantai Klara memiliki pasir putih lembut dan air biru jernih. Relatif sepi dan cocok untuk yang mencari ketenangan jauh dari keramaian.',10000,3000,'Desa Lempasing','Padang Cermin',-5.56120,105.23450,'pantai-klara.jpg',4.4,'08:00 - 17:00','Senin - Minggu','pantai,sepi,healing,pasir putih,tenang','pantai-klara'),
(1,'Pantai Wartawan','Pantai alami yang belum terlalu ramai wisatawan. Cocok untuk yang ingin menikmati suasana pantai yang natural dan autentik.',5000,2000,'Desa Batu Menyan','Padang Cermin',-5.58900,105.21230,'pantai-wartawan.jpg',4.1,'07:00 - 17:00','Senin - Minggu','pantai,sepi,alami,murah,healing','pantai-wartawan'),
(2,'Air Terjun Way Lalaan','Air terjun setinggi 30 meter dengan kolam alami di bawahnya. Trekking 45 menit melewati hutan tropis yang sejuk. Spot favorit pecinta alam.',10000,2000,'Desa Way Lalaan','Way Lima',-5.48760,105.01230,'air-terjun-way-lalaan.jpg',4.6,'08:00 - 16:00','Senin - Minggu','air terjun,trekking,alam,sejuk,kolam alami','air-terjun-way-lalaan'),
(2,'Air Terjun Curug Tinggi','Curug Tinggi memiliki ketinggian 50 meter dan tersembunyi di hutan pegunungan. Perjalanan menantang namun sebanding dengan keindahannya.',5000,2000,'Desa Gunung Rejo','Padang Cermin',-5.52340,105.18760,'curug-tinggi.jpg',4.4,'08:00 - 15:00','Senin - Sabtu','air terjun,petualangan,tersembunyi,alam,trekking','air-terjun-curug-tinggi'),
(3,'Pulau Tangkil','Pulau kecil eksotis yang bisa dicapai 15 menit perahu dari Pantai Mutun. Snorkeling dengan terumbu karang alami dan pantai pasir putih.',25000,0,'Pulau Tangkil (dari Pantai Mutun)','Padang Cermin',-5.57010,105.25010,'pulau-tangkil.jpg',4.8,'08:00 - 16:00','Senin - Minggu','pulau,snorkeling,terumbu karang,pasir putih,perahu','pulau-tangkil'),
(3,'Pulau Legundi','Pulau tenang dengan pantai pasir putih dan hutan bakau. Cocok untuk camping, memancing, dan menikmati keindahan alam bahari.',15000,0,'Kepulauan Legundi','Punduh Pedada',-5.63450,105.16540,'pulau-legundi.jpg',4.3,'08:00 - 17:00','Senin - Minggu','pulau,camping,memancing,bakau,tenang','pulau-legundi'),
(4,'Taman Wisata Pahawang','Pahawang adalah surga snorkeling terbaik di Lampung. Terumbu karang pristine dengan ikan warna-warni terlihat dari permukaan air jernih.',35000,0,'Pulau Pahawang','Punduh Pedada',-5.66780,105.21230,'pahawang.jpg',4.9,'07:00 - 17:00','Senin - Minggu','snorkeling,diving,terumbu karang,terbaik,pulau','taman-wisata-pahawang'),
(4,'Spot Snorkeling Tegal Mas','Pulau Tegal Mas menawarkan snorkeling dengan visibility sangat baik. Tersedia cottage apung unik untuk menginap di atas laut.',30000,0,'Pulau Tegal Mas','Padang Cermin',-5.55430,105.26780,'tegal-mas.jpg',4.7,'08:00 - 16:00','Senin - Minggu','snorkeling,pulau,cottage apung,menginap,laut','spot-snorkeling-tegal-mas'),
(5,'Rumah Makan Ikan Bakar Pesawaran','Ikan bakar segar langsung dari nelayan lokal dengan bumbu khas Lampung. Menu favorit: ikan kakap bakar, udang galah, dan cumi saus padang.',0,2000,'Jl. Raya Padang Cermin','Padang Cermin',-5.54560,105.22340,'ikan-bakar.jpg',4.2,'10:00 - 21:00','Senin - Minggu','kuliner,ikan bakar,seafood,murah,nelayan','rumah-makan-ikan-bakar'),
(5,'Warung Kopi Tradisional Pesawaran','Kopi robusta khas Lampung diseduh tradisional dengan suasana pedesaan yang asri. Tersedia juga pisang goreng dan kue tradisional.',0,0,'Desa Hanura','Padang Cermin',-5.53890,105.21890,'warung-kopi.jpg',4.0,'07:00 - 22:00','Senin - Minggu','kuliner,kopi,robusta,tradisional,santai','warung-kopi-tradisional'),
(6,'Desa Wisata Hanura','Wisata edukasi kehidupan nelayan dan budaya pesisir Lampung. Paket belajar membuat kerajinan tapis dan menenun kain tradisional.',15000,3000,'Desa Hanura','Padang Cermin',-5.53450,105.21560,'desa-hanura.jpg',4.1,'08:00 - 16:00','Senin - Sabtu','edukasi,budaya,desa wisata,kerajinan,tapis','desa-wisata-hanura'),
(7,'Pura Puncak Pesawaran','Pura dengan arsitektur Bali di puncak bukit menghadap laut. Tempat spiritual sekaligus spot foto panorama Teluk Lampung.',5000,2000,'Bukit Pesawaran','Padang Cermin',-5.55670,105.23450,'pura-pesawaran.jpg',4.5,'08:00 - 17:00','Senin - Minggu','budaya,spiritual,panorama,pura,puncak','pura-puncak-pesawaran'),
(8,'Hutan Mangrove Pesawaran','Hutan mangrove luas dengan jembatan kayu tracking sepanjang 1.5 km. Ekosistem terjaga dengan berbagai jenis burung dan biota laut.',10000,3000,'Desa Gebang','Padang Cermin',-5.52340,105.20890,'mangrove.jpg',4.3,'08:00 - 17:00','Senin - Minggu','alam,mangrove,tracking,burung,edukasi,jembatan','hutan-mangrove-pesawaran'),
(8,'Bukit Pesawaran Indah','Pemandangan 360 derajat laut dan pegunungan. Spot sunrise terbaik di Pesawaran dengan udara pegunungan yang sejuk dan segar.',5000,2000,'Desa Pesawaran Indah','Way Lima',-5.49340,105.02340,'bukit-pesawaran.jpg',4.4,'05:00 - 17:00','Senin - Minggu','alam,bukit,sunrise,panorama,healing,sejuk','bukit-pesawaran-indah'),
(8,'Taman Wisata Batu Putu','Taman wisata alam dengan air terjun mini dan kolam alami dikelilingi tebing batu. Cocok untuk piknik keluarga.',10000,3000,'Batu Putu','Padang Cermin',-5.51230,105.19870,'batu-putu.jpg',4.0,'08:00 - 16:00','Senin - Minggu','alam,keluarga,piknik,air terjun,sejuk','taman-wisata-batu-putu'),
(9,'Jembatan Cinta Sari Ringgung','Jembatan kayu ikonik menjorok ke laut sepanjang 200 meter. Spot foto paling populer dan romantis di Pesawaran.',20000,5000,'Pantai Sari Ringgung','Padang Cermin',-5.57380,105.25700,'jembatan-cinta.jpg',4.7,'08:00 - 17:00','Senin - Minggu','foto,instagramable,jembatan,romantis,laut','jembatan-cinta-sari-ringgung'),
(9,'Gazebo Terapung Mutun','Gazebo mengapung di atas laut dengan panorama Pulau Tangkil. Tempat bersantai sambil menikmati sunset dan angin laut.',15000,5000,'Pantai Mutun','Padang Cermin',-5.56750,105.24600,'gazebo-terapung.jpg',4.2,'08:00 - 17:00','Senin - Minggu','foto,santai,laut,sunset,unik','gazebo-terapung-mutun');

-- Fasilitas
INSERT INTO tb_fasilitas (id_destinasi, nama_fasilitas, icon, keterangan) VALUES
(1,'Toilet','🚻','Toilet umum bersih'),(1,'Parkir','🅿️','Area parkir luas mobil & motor'),(1,'Musholla','🕌','Musholla tersedia'),(1,'Warung','🏪','Warung makan & minum'),(1,'Wahana Air','🚤','Banana boat, jet ski, perahu'),
(2,'Toilet','🚻','Toilet sederhana'),(2,'Parkir','🅿️','Parkir motor & mobil'),(2,'Warung','🏪','Warung kecil'),
(3,'Toilet','🚻','Toilet tersedia'),(3,'Parkir','🅿️','Area parkir'),(3,'Musholla','🕌','Musholla'),(3,'Warung','🏪','Warung makan'),(3,'Gazebo','🏠','Gazebo istirahat'),
(5,'Toilet','🚻','Toilet bersih'),(5,'Parkir','🅿️','Area parkir'),(5,'Warung','🏪','Kios makanan'),(5,'Penginapan','🏨','Homestay terdekat'),
(8,'Parkir','🅿️','Parkir perahu'),(8,'Warung','🏪','Kios di pulau'),(8,'Snorkeling Gear','🤿','Sewa alat snorkeling'),
(10,'Toilet','🚻','Toilet tersedia'),(10,'Parkir','🅿️','Parkir luas'),(10,'Snorkeling Gear','🤿','Sewa alat snorkeling'),(10,'Penginapan','🏨','Cottage tersedia'),(10,'Warung','🏪','Restoran di lokasi');

-- Kata Kunci NLP
INSERT INTO tb_kata_kunci (intent, kata_kunci, bobot) VALUES
('CARI_PANTAI','pantai',3),('CARI_PANTAI','beach',3),('CARI_PANTAI','laut',2),('CARI_PANTAI','pesisir',2),('CARI_PANTAI','pasir',2),
('CARI_AIRTERJUN','air terjun',3),('CARI_AIRTERJUN','waterfall',3),('CARI_AIRTERJUN','curug',3),('CARI_AIRTERJUN','terjun',2),
('CARI_SNORKELING','snorkeling',3),('CARI_SNORKELING','diving',3),('CARI_SNORKELING','selam',2),('CARI_SNORKELING','terumbu',2),('CARI_SNORKELING','bawah laut',2),
('CARI_PULAU','pulau',3),('CARI_PULAU','island',3),('CARI_PULAU','kepulauan',2),
('CARI_KULINER','kuliner',3),('CARI_KULINER','makanan',3),('CARI_KULINER','makan',2),('CARI_KULINER','restoran',2),('CARI_KULINER','warung',2),('CARI_KULINER','kopi',2),('CARI_KULINER','seafood',2),
('CARI_MURAH','murah',3),('CARI_MURAH','gratis',3),('CARI_MURAH','hemat',2),('CARI_MURAH','budget',2),('CARI_MURAH','terjangkau',2),
('CARI_KELUARGA','keluarga',3),('CARI_KELUARGA','anak',2),('CARI_KELUARGA','family',2),('CARI_KELUARGA','rombongan',2),
('CARI_HEALING','healing',3),('CARI_HEALING','sepi',2),('CARI_HEALING','tenang',2),('CARI_HEALING','rileks',2),('CARI_HEALING','santai',2),
('CARI_FOTO','foto',3),('CARI_FOTO','instagramable',3),('CARI_FOTO','spot',2),('CARI_FOTO','selfie',2),('CARI_FOTO','keren',2),
('CARI_EDUKASI','edukasi',3),('CARI_EDUKASI','belajar',2),('CARI_EDUKASI','pendidikan',2),('CARI_EDUKASI','study tour',3),
('CARI_BUDAYA','budaya',3),('CARI_BUDAYA','sejarah',2),('CARI_BUDAYA','tradisional',2),('CARI_BUDAYA','adat',2),
('CARI_ALAM','alam',3),('CARI_ALAM','hutan',2),('CARI_ALAM','gunung',2),('CARI_ALAM','bukit',2),('CARI_ALAM','trekking',2),('CARI_ALAM','mangrove',2),
('CARI_WISATA','wisata',2),('CARI_WISATA','tempat',2),('CARI_WISATA','destinasi',2),('CARI_WISATA','jalan-jalan',2),('CARI_WISATA','liburan',2),('CARI_WISATA','rekomendasi',2),
('INFO_HARGA','harga',3),('INFO_HARGA','tiket',3),('INFO_HARGA','biaya',2),('INFO_HARGA','tarif',2),('INFO_HARGA','htm',3),('INFO_HARGA','bayar',2),
('INFO_FASILITAS','fasilitas',3),('INFO_FASILITAS','toilet',2),('INFO_FASILITAS','parkir',2),('INFO_FASILITAS','musholla',2),('INFO_FASILITAS','penginapan',2),
('INFO_LOKASI','lokasi',3),('INFO_LOKASI','alamat',3),('INFO_LOKASI','maps',2),('INFO_LOKASI','dimana',2),('INFO_LOKASI','arah',2),
('SALAM','halo',3),('SALAM','hai',3),('SALAM','hello',3),('SALAM','hi',3),('SALAM','selamat pagi',3),('SALAM','selamat siang',3),('SALAM','assalamualaikum',3),
('TERIMAKASIH','makasih',3),('TERIMAKASIH','terima kasih',3),('TERIMAKASIH','thanks',3),('TERIMAKASIH','thank you',3);

-- Chat Log Dummy (simulasi percakapan real)
INSERT INTO tb_chat_log (user_message, bot_response, detected_intent, detected_keywords, created_at) VALUES
('Halo, mau tanya dong','Halo! Selamat datang di Kemilau Pesawaran. Ada yang bisa saya bantu?','SALAM','halo','2026-05-20 09:15:00'),
('pantai yang bagus di pesawaran apa ya?','Berikut rekomendasi pantai terbaik di Pesawaran...','CARI_PANTAI','pantai,bagus','2026-05-20 09:16:00'),
('ada snorkeling gak?','Tentu! Pesawaran punya spot snorkeling terbaik di Lampung...','CARI_SNORKELING','snorkeling','2026-05-21 10:30:00'),
('wisata murah buat keluarga','Berikut destinasi ramah keluarga dengan harga terjangkau...','CARI_MURAH','murah,keluarga','2026-05-22 14:00:00'),
('mau healing ke tempat sepi','Rekomendasi tempat healing yang tenang di Pesawaran...','CARI_HEALING','healing,sepi','2026-05-23 08:45:00'),
('spot foto instagramable','Ini dia spot foto terbaik di Pesawaran...','CARI_FOTO','foto,instagramable','2026-05-24 11:20:00'),
('harga tiket pahawang berapa?','Tiket masuk Taman Wisata Pahawang Rp 35.000...','INFO_HARGA','harga,tiket,pahawang','2026-05-25 13:00:00'),
('ada air terjun gak di pesawaran?','Ada! Pesawaran punya air terjun yang indah...','CARI_AIRTERJUN','air terjun','2026-05-26 09:30:00'),
('kuliner seafood enak dimana','Rekomendasi kuliner seafood segar di Pesawaran...','CARI_KULINER','kuliner,seafood','2026-05-27 12:00:00'),
('terima kasih infonya','Sama-sama! Semoga liburanmu menyenangkan!','TERIMAKASIH','terima kasih','2026-05-27 12:05:00'),
('rekomendasi pulau yang bagus','Berikut pulau-pulau eksotis di Pesawaran...','CARI_PULAU','pulau,rekomendasi','2026-05-28 10:00:00'),
('wisata alam trekking','Destinasi alam untuk trekking di Pesawaran...','CARI_ALAM','alam,trekking','2026-05-28 15:30:00'),
('fasilitas di pantai mutun apa aja?','Pantai Mutun memiliki fasilitas lengkap...','INFO_FASILITAS','fasilitas,pantai mutun','2026-05-29 08:00:00'),
('lokasi pantai sari ringgung dimana?','Pantai Sari Ringgung terletak di Desa Sidodadi, Kec. Padang Cermin...','INFO_LOKASI','lokasi,sari ringgung','2026-05-29 09:15:00'),
('assalamualaikum','Waalaikumsalam! Selamat datang di Kemilau Pesawaran...','SALAM','assalamualaikum','2026-05-29 10:00:00');
