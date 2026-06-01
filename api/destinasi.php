<?php
/**
 * API Endpoint - Destinasi
 * GET /api/destinasi.php?kategori=pantai&sort=rating&limit=8
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

try {
    $db = getDB();

    $kategori = $_GET['kategori'] ?? '';
    $sort = $_GET['sort'] ?? 'rating';
    $limit = min((int)($_GET['limit'] ?? 8), 50);
    $search = $_GET['search'] ?? '';

    $conditions = ["d.status = 'aktif'"];
    $params = [];

    if (!empty($kategori)) {
        $conditions[] = "(k.nama_kategori LIKE ? OR k.id_kategori = ?)";
        $params[] = "%$kategori%";
        $params[] = (int)$kategori;
    }

    if (!empty($search)) {
        $conditions[] = "(d.nama_destinasi LIKE ? OR d.deskripsi LIKE ? OR d.tags LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $orderBy = match($sort) {
        'harga' => 'd.harga_tiket ASC',
        'nama' => 'd.nama_destinasi ASC',
        'terbaru' => 'd.created_at DESC',
        default => 'd.rating DESC'
    };

    $where = implode(' AND ', $conditions);
    $sql = "SELECT d.*, k.nama_kategori, k.icon 
            FROM tb_destinasi d 
            JOIN tb_kategori k ON d.id_kategori = k.id_kategori 
            WHERE $where 
            ORDER BY $orderBy 
            LIMIT $limit";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $destinations = $stmt->fetchAll();

    $result = [];
    foreach ($destinations as $dest) {
        $result[] = [
            'id' => $dest['id_destinasi'],
            'nama' => $dest['nama_destinasi'],
            'kategori' => $dest['nama_kategori'],
            'icon' => $dest['icon'],
            'harga' => (int)$dest['harga_tiket'],
            'harga_formatted' => formatRupiah($dest['harga_tiket']),
            'rating' => (float)$dest['rating'],
            'kecamatan' => $dest['kecamatan'],
            'slug' => $dest['slug'],
            'foto' => getDestinationImage($dest['foto_utama']),
            'deskripsi' => truncate($dest['deskripsi'], 150)
        ];
    }

    echo json_encode(['status' => 'success', 'data' => $result, 'count' => count($result)], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    error_log("Destinasi API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan server']);
}
