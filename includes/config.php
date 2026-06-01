<?php
/**
 * Konfigurasi Aplikasi Kemilau Pesawaran
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'pesawaran_smarttour');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'Kemilau Pesawaran');
define('APP_TAGLINE', 'Chatbot Rekomendasi Wisata Kabupaten Pesawaran');
define('APP_VERSION', '2.0');
define('APP_COLLAB', 'Program ini dikembangkan atas kerjasama Universitas Teknokrat Indonesia dengan Dinas Pariwisata Kabupaten Pesawaran');

// Base URL - auto detect
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

// Find project root relative to current script
$projectRoot = '/ProjectPesawaran';
define('BASE_URL', $protocol . '://' . $host . $projectRoot);

// File Paths
define('ROOT_PATH', str_replace('\\', '/', dirname(__DIR__)) . '/');
define('UPLOAD_PATH', ROOT_PATH . 'uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

// Upload limits
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
