<?php require_once __DIR__ . '/config.php'; require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $pageDescription ?? 'Temukan destinasi wisata terbaik di Kabupaten Pesawaran melalui chatbot AI berbasis NLP. Cukup ketik pertanyaan, dapatkan rekomendasi!' ?>">
    <title><?= isset($pageTitle) ? "$pageTitle - " . APP_NAME : APP_NAME . ' - ' . APP_TAGLINE ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/chatbot.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/img/logo-kemilau.png">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="<?= BASE_URL ?>" class="navbar-brand">
                <img src="<?= BASE_URL ?>/assets/img/logo-kemilau.png" alt="Kemilau Pesawaran">
                <span>Kemilau Pesawaran</span>
            </a>
            <div class="nav-links" id="navLinks">
                <a href="<?= BASE_URL ?>" class="<?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>">Beranda</a>
                <a href="<?= BASE_URL ?>/jelajahi.php" class="<?= ($currentPage ?? '') === 'jelajahi' ? 'active' : '' ?>">Jelajahi</a>
                <a href="<?= BASE_URL ?>/tentang.php" class="<?= ($currentPage ?? '') === 'tentang' ? 'active' : '' ?>">Tentang</a>
                <a href="<?= BASE_URL ?>/admin/" class="btn btn-outline btn-sm" style="margin-left: 8px;">Admin Login</a>
            </div>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>
