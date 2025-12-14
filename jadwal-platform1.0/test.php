<?php
include 'config/database.php';

echo "<h1>Testing SQLite Database</h1>";
echo "<p>Jika muncul data di bawah, berarti berhasil!</p>";

// Test insert data sample
$sql = "INSERT INTO jadwal (tanggal, kegiatan, kategori, status, keterangan) 
        VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute(['2024-01-15', 'Testing SQLite Connection', 'harian', 'selesai', 'Test berhasil!']);

echo "✅ Data berhasil dimasukkan!<br><br>";

// Test select data
$stmt = $pdo->query("SELECT * FROM jadwal");
$results = $stmt->fetchAll();

if ($results) {
    echo "<h2>Data dalam database:</h2>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Tanggal</th><th>Kegiatan</th><th>Kategori</th><th>Status</th></tr>";
    foreach ($results as $row) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['tanggal']}</td>";
        echo "<td>{$row['kegiatan']}</td>";
        echo "<td>{$row['kategori']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tidak ada data";
}

echo "<br><br><a href='index.php'>Lanjut ke Aplikasi</a>";
?>