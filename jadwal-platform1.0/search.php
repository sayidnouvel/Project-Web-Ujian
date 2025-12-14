<?php 
include 'config/database.php';  // ← TAMBAH INI

$keyword = $_GET['keyword'] ?? '';
$results = [];
$total_results = 0;

if ($keyword) {
    $sql = "SELECT * FROM jadwal 
            WHERE kegiatan LIKE ? OR keterangan LIKE ? 
            ORDER BY tanggal DESC, created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%$keyword%", "%$keyword%"]);
    $results = $stmt->fetchAll();
    $total_results = count($results);
}
?>

<?php include 'includes/header.php'; ?>  

<div class="container">
    <h2>🔍 Cari Jadwal</h2>
    <p>Masukkan kata kunci untuk mencari jadwal berdasarkan nama kegiatan atau keterangan</p>
    
    <!-- Form Pencarian -->
    <form method="GET" class="search-form">
        <input type="text" name="keyword" 
               placeholder="Contoh: meeting, olahraga, presentasi..." 
               value="<?php echo htmlspecialchars($keyword); ?>"
               required>
        <button type="submit" class="btn">🔎 Cari</button>
    </form>
    
    <?php if ($keyword): ?>
        <div class="search-results">
            <h3>Hasil Pencarian untuk "<?php echo htmlspecialchars($keyword); ?>"</h3>
            <p class="result-count">Ditemukan <?php echo $total_results; ?> jadwal</p>
            
            <?php if ($results): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kegiatan</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $j): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($j['tanggal'])); ?></td>
                                <td><?php echo highlightKeyword(htmlspecialchars($j['kegiatan']), $keyword); ?></td>
                                <td><span class="badge <?php echo $j['kategori']; ?>"><?php echo ucfirst($j['kategori']); ?></span></td>
                                <td><span class="status <?php echo $j['status']; ?>"><?php echo ucfirst($j['status']); ?></span></td>
                                <td><?php echo $j['keterangan'] ? highlightKeyword(htmlspecialchars($j['keterangan']), $keyword) : '<em style="color:#999;">-</em>'; ?></td>
                                <td class="actions">
                                    <a href="update.php?id=<?php echo $j['id']; ?>" class="btn small">✏️ Edit</a>
                                    <a href="delete.php?id=<?php echo $j['id']; ?>" class="btn small danger" 
                                       onclick="return confirm('Hapus jadwal ini?')">🗑️ Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <p>❌ Tidak ditemukan jadwal dengan kata kunci "<?php echo htmlspecialchars($keyword); ?>"</p>
                    <p>Silakan coba dengan kata kunci lain atau <a href="create.php">buat jadwal baru</a>.</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <div class="action-buttons">
        <a href="read.php" class="btn">📋 Lihat Semua Jadwal</a>
        <a href="index.php" class="btn secondary">🏠 Kembali ke Menu</a>
    </div>
</div>

<?php 
// Function untuk highlight keyword
function highlightKeyword($text, $keyword) {
    if (empty($keyword)) return $text;
    return preg_replace("/($keyword)/i", '<mark style="background:yellow;">$1</mark>', $text);
}
?>

<?php include 'includes/footer.php'; ?>