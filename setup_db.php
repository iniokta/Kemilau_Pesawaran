<?php
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec('CREATE DATABASE IF NOT EXISTS pesawaran_smarttour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "Database created.\n";
    
    // Import schema
    $pdo->exec('USE pesawaran_smarttour');
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    
    // Remove CREATE DATABASE and USE lines (already done above)
    $sql = preg_replace('/CREATE DATABASE.*?;/s', '', $sql);
    $sql = preg_replace('/USE\s+\w+;/', '', $sql);
    
    $pdo->exec($sql);
    echo "Schema imported successfully.\n";
    
    // Verify
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM pesawaran_smarttour.tb_destinasi");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['c'];
    echo "Destinations: $count\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM pesawaran_smarttour.tb_kategori");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['c'];
    echo "Categories: $count\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM pesawaran_smarttour.tb_kata_kunci");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['c'];
    echo "Keywords: $count\n";
    
    echo "DONE!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
