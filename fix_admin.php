<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=pesawaran_smarttour', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fix admin password
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE tb_admin SET password = ? WHERE username = 'admin'")->execute([$hash]);
    echo "Admin password updated.\n";
    
    // Add last_login column if not exists
    try {
        $pdo->exec("ALTER TABLE tb_admin ADD COLUMN last_login TIMESTAMP NULL AFTER nama_lengkap");
        echo "Added last_login column.\n";
    } catch (Exception $e) {
        echo "last_login column already exists.\n";
    }
    
    // Fix chat_log - add created_at alias if timestamp column exists
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM tb_chat_log LIKE 'created_at'")->fetchAll();
        if (empty($cols)) {
            $pdo->exec("ALTER TABLE tb_chat_log CHANGE COLUMN `timestamp` `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
            echo "Renamed timestamp to created_at in tb_chat_log.\n";
        } else {
            echo "created_at already exists in tb_chat_log.\n";
        }
    } catch (Exception $e) {
        echo "chat_log fix: " . $e->getMessage() . "\n";
    }
    
    // Verify login
    $stmt = $pdo->query("SELECT * FROM tb_admin WHERE username = 'admin'");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    $ok = password_verify('admin123', $admin['password']);
    echo "Login test: " . ($ok ? "SUCCESS" : "FAIL") . "\n";
    
    echo "DONE!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
