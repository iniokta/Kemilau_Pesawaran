<?php
/**
 * Admin Header / Sidebar Include
 */
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';

session_start();
if (!isset($_SESSION['admin_id'])) {
    redirect(BASE_URL . '/admin/');
}
$adminNama = $_SESSION['admin_nama'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Dashboard' ?> - Admin Kemilau Pesawaran</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/img/logo-kemilau.png">
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-brand">
            <img src="<?= BASE_URL ?>/assets/img/logo-kemilau.png" alt="Logo">
            Kemilau Pesawaran
        </div>
        <nav class="admin-sidebar-nav">
            <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= ($adminPage ?? '') === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/destinasi.php" class="<?= ($adminPage ?? '') === 'destinasi' ? 'active' : '' ?>"><i class="fas fa-map-marked-alt"></i> Destinasi</a>
            <a href="<?= BASE_URL ?>/admin/kategori.php" class="<?= ($adminPage ?? '') === 'kategori' ? 'active' : '' ?>"><i class="fas fa-folder"></i> Kategori</a>
            <a href="<?= BASE_URL ?>/admin/chatlog.php" class="<?= ($adminPage ?? '') === 'chatlog' ? 'active' : '' ?>"><i class="fas fa-comments"></i> Chat Log</a>
        </nav>
        <div class="admin-sidebar-footer">
            <a href="<?= BASE_URL ?>/admin/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </aside>

    <!-- Main -->
    <div class="admin-main">
        <header class="admin-topbar">
            <h2><?= $pageTitle ?? 'Dashboard' ?></h2>
            <div class="admin-topbar-user"><i class="fas fa-user-circle"></i> <?= sanitize($adminNama) ?></div>
        </header>
        <div class="admin-content">
