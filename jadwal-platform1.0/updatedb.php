<?php
$db_path = 'database/jadwal.db';

try {
    // Connect to SQLite database
    $pdo = new PDO("sqlite:" . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if column already exists
    $check = $pdo->query("PRAGMA table_info(jadwal)");
    $columns = $check->fetchAll(PDO::FETCH_ASSOC);
    
    $column_exists = false;
    foreach ($columns as $column) {
        if ($column['name'] === 'gambar') {
            $column_exists = true;
            break;
        }
    }
    
    if (!$column_exists) {
        // Add new column
        $pdo->exec("ALTER TABLE jadwal ADD COLUMN gambar TEXT");
        echo "✅ SUCCESS: Kolom 'gambar' berhasil ditambahkan ke database!";
    } else {
        echo "✅ INFO: Kolom 'gambar' sudah ada di database.";
    }
    
} catch (PDOException $e) {
    echo "❌ ERROR: " . $e->getMessage();
}
?>