<?php
$adminPage = 'dashboard';
$pageTitle = 'Dashboard';

require_once __DIR__ . '/includes/header.php';
$db = getDB();

$totalDest = $db->query("SELECT COUNT(*) FROM tb_destinasi WHERE status='aktif'")->fetchColumn();
$totalKat = $db->query("SELECT COUNT(*) FROM tb_kategori")->fetchColumn();
$totalChat = $db->query("SELECT COUNT(*) FROM tb_chat_log WHERE MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())")->fetchColumn();
$totalAll = $db->query("SELECT COUNT(*) FROM tb_destinasi")->fetchColumn();

// Recent chats
$recentChats = $db->query("SELECT user_message, detected_intent, created_at FROM tb_chat_log ORDER BY created_at DESC LIMIT 10")->fetchAll();

// Popular keywords
$popularKeywords = $db->query("SELECT detected_keywords, COUNT(*) as total FROM tb_chat_log WHERE detected_keywords != '' GROUP BY detected_keywords ORDER BY total DESC LIMIT 5")->fetchAll();

// Latest destinations
$latestDest = $db->query("SELECT d.*, k.nama_kategori FROM tb_destinasi d JOIN tb_kategori k ON d.id_kategori = k.id_kategori ORDER BY d.created_at DESC LIMIT 5")->fetchAll();
?>

<!-- Stats -->
<div class="admin-stats">
    <div class="admin-stat-card">
        <div class="admin-stat-icon blue"><i class="fas fa-map-marked-alt"></i></div>
        <div class="admin-stat-info">
            <div class="value"><?= $totalDest ?></div>
            <div class="label">Destinasi Aktif</div>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-icon cyan"><i class="fas fa-folder"></i></div>
        <div class="admin-stat-info">
            <div class="value"><?= $totalKat ?></div>
            <div class="label">Kategori Wisata</div>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-icon amber"><i class="fas fa-comments"></i></div>
        <div class="admin-stat-info">
            <div class="value"><?= $totalChat ?></div>
            <div class="label">Chat Bulan Ini</div>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-icon green"><i class="fas fa-globe"></i></div>
        <div class="admin-stat-info">
            <div class="value"><?= $totalAll ?></div>
            <div class="label">Total Destinasi</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <!-- Recent Chats -->
    <div class="admin-card">
        <div class="admin-card-header"><h3><i class="fas fa-comments"></i> Percakapan Terbaru</h3></div>
        <div class="admin-card-body">
            <table class="admin-table">
                <thead><tr><th>Pesan User</th><th>Intent</th><th>Waktu</th></tr></thead>
                <tbody>
                <?php if (empty($recentChats)): ?>
                    <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada percakapan</td></tr>
                <?php else: foreach ($recentChats as $chat): ?>
                    <tr>
                        <td><?= truncate(sanitize($chat['user_message']), 40) ?></td>
                        <td><span class="badge badge-success"><?= sanitize($chat['detected_intent'] ?: '-') ?></span></td>
                        <td style="font-size:0.8rem;color:var(--text-muted);"><?= date('d/m H:i', strtotime($chat['created_at'])) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Latest Destinations -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="fas fa-map"></i> Destinasi Terbaru</h3>
            <a href="<?= BASE_URL ?>/admin/destinasi.php" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="admin-card-body">
            <table class="admin-table">
                <thead><tr><th>Nama</th><th>Kategori</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($latestDest as $d): ?>
                <tr>
                    <td style="font-weight:600;"><?= sanitize($d['nama_destinasi']) ?></td>
                    <td><?= sanitize($d['nama_kategori']) ?></td>
                    <td><span class="badge <?= $d['status'] === 'aktif' ? 'badge-success' : 'badge-danger' ?>"><?= ucfirst($d['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
