<?php
$adminPage = 'chatlog';
$pageTitle = 'Chat Log';

require_once __DIR__ . '/includes/header.php';
$db = getDB();

// Handle clear
if (isset($_GET['clear']) && $_GET['clear'] === 'all') {
    $db->exec("TRUNCATE TABLE tb_chat_log");
    echo '<div class="alert alert-success">Chat log berhasil dikosongkan.</div>';
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$total = $db->query("SELECT COUNT(*) FROM tb_chat_log")->fetchColumn();
$totalPages = ceil($total / $perPage);

$logs = $db->query("SELECT * FROM tb_chat_log ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="fas fa-comments"></i> Log Percakapan Chatbot (<?= $total ?> total)</h3>
        <a href="?clear=all" class="btn btn-sm btn-delete" onclick="return confirm('Yakin kosongkan semua log?')"><i class="fas fa-trash"></i> Kosongkan Log</a>
    </div>
    <div class="admin-card-body">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pesan User</th>
                    <th>Respons Bot</th>
                    <th>Intent</th>
                    <th>Keywords</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($logs)): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px;">Belum ada log percakapan</td></tr>
            <?php else: foreach ($logs as $i => $log): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td style="font-weight:600;max-width:200px;"><?= truncate(sanitize($log['user_message']), 50) ?></td>
                    <td style="max-width:250px;color:var(--text-muted);font-size:0.85rem;"><?= truncate(sanitize($log['bot_response']), 60) ?></td>
                    <td><span class="badge badge-success"><?= sanitize($log['detected_intent'] ?: '-') ?></span></td>
                    <td style="font-size:0.8rem;color:var(--text-muted);"><?= sanitize($log['detected_keywords'] ?: '-') ?></td>
                    <td style="font-size:0.8rem;color:var(--text-muted);white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($totalPages > 1): ?>
<div style="display:flex;justify-content:center;gap:8px;margin-top:16px;">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="?page=<?= $p ?>" class="btn btn-sm <?= $p === $page ? 'btn-primary' : 'btn-outline' ?>"><?= $p ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
