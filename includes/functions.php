<?php
/**
 * Helper Functions - Pesawaran SmartTour
 */

/**
 * Format angka ke format Rupiah
 */
function formatRupiah($amount) {
    if ($amount == 0) return 'Gratis';
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Generate URL slug dari teks
 */
function slugify($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Potong teks dengan ellipsis
 */
function truncate($text, $length = 100) {
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '...';
}

/**
 * Sanitasi input untuk mencegah XSS
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Cek apakah admin sudah login
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Redirect ke URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Upload image dengan validasi
 */
function uploadImage($file, $subdir = 'destinasi') {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload gagal.'];
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'message' => 'Ukuran file terlalu besar (max 5MB).'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau WebP.'];
    }

    $uploadDir = UPLOAD_PATH . $subdir . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('dest_') . '.' . $ext;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $subdir . '/' . $filename];
    }

    return ['success' => false, 'message' => 'Gagal menyimpan file.'];
}

/**
 * Hapus file upload
 */
function deleteUploadedFile($path) {
    $fullPath = UPLOAD_PATH . $path;
    if (file_exists($fullPath)) {
        unlink($fullPath);
    }
}

/**
 * Format tanggal ke bahasa Indonesia
 */
function formatTanggal($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $timestamp = strtotime($date);
    $d = date('j', $timestamp);
    $m = (int)date('n', $timestamp);
    $y = date('Y', $timestamp);
    return "$d {$bulan[$m]} $y";
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validasi CSRF token
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get rating stars HTML
 */
function getRatingStars($rating) {
    $html = '';
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    
    for ($i = 0; $i < $fullStars; $i++) {
        $html .= '<i class="fas fa-star"></i>';
    }
    if ($halfStar) {
        $html .= '<i class="fas fa-star-half-alt"></i>';
        $fullStars++;
    }
    for ($i = $fullStars; $i < 5; $i++) {
        $html .= '<i class="far fa-star"></i>';
    }
    return $html;
}

/**
 * Get image URL for destination
 */
function getDestinationImage($foto) {
    if (empty($foto)) {
        return BASE_URL . '/assets/img/placeholder.jpg';
    }
    // Check if it's an uploaded file or a default asset
    if (strpos($foto, 'destinasi/') === 0) {
        return UPLOAD_URL . $foto;
    }
    return BASE_URL . '/assets/img/destinations/' . $foto;
}
