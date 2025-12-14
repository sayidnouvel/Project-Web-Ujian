<?php 
include 'config/database.php';

// Ambil filter kategori jika ada
$kategori_filter = $_GET['kategori'] ?? '';

// Query data
$sql = "SELECT * FROM jadwal";
$params = [];

if ($kategori_filter) {
    $sql .= " WHERE kategori = ?";
    $params[] = $kategori_filter;
}

$sql .= " ORDER BY tanggal DESC, created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jadwal = $stmt->fetchAll();

// Hitung total
$total_jadwal = count($jadwal);
?>

<?php include 'includes/header.php'; ?>  

<div class="container">
    <h2>📋 Daftar Semua Jadwal</h2>
    
    <!-- Filter dan Info -->
    <div class="filter-section">
        <div class="filter-form">
            <label><strong>Filter by Kategori:</strong></label>
            <select name="kategori" onchange="window.location.href='?kategori='+this.value">
                <option value="">Semua Kategori (<?php echo $total_jadwal; ?>)</option>
                <option value="harian" <?php echo $kategori_filter == 'harian' ? 'selected' : ''; ?>>
                    Harian (<?php echo count(array_filter($jadwal, function($j) { return $j['kategori'] == 'harian'; })); ?>)
                </option>
                <option value="mingguan" <?php echo $kategori_filter == 'mingguan' ? 'selected' : ''; ?>>
                    Mingguan (<?php echo count(array_filter($jadwal, function($j) { return $j['kategori'] == 'mingguan'; })); ?>)
                </option>
                <option value="bulanan" <?php echo $kategori_filter == 'bulanan' ? 'selected' : ''; ?>>
                    Bulanan (<?php echo count(array_filter($jadwal, function($j) { return $j['kategori'] == 'bulanan'; })); ?>)
                </option>
            </select>
        </div>
        
        <div class="summary">
            <strong>Total: <?php echo $total_jadwal; ?> jadwal</strong>
        </div>
    </div>
    
    <!-- Tabel Jadwal -->
    <?php if ($jadwal): ?>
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
                    <?php foreach ($jadwal as $j): ?>
                    <tr>
                        <td>
                            <strong><?php echo date('d/m/Y', strtotime($j['tanggal'])); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($j['kegiatan']); ?></td>
                        <td>
                            <span class="badge <?php echo $j['kategori']; ?>">
                                <?php echo ucfirst($j['kategori']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status <?php echo $j['status']; ?>">
                                <?php 
                                $status_text = [
                                    'belum' => 'Belum',
                                    'proses' => 'Proses', 
                                    'selesai' => 'Selesai'
                                ];
                                echo $status_text[$j['status']]; 
                                ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $j['keterangan'] ? htmlspecialchars($j['keterangan']) : '<em style="color:#999;">-</em>'; ?>
                        </td>
                        <td class="actions">
                            <a href="update.php?id=<?php echo $j['id']; ?>" class="btn small">✏️ Edit</a>
                            <a href="delete.php?id=<?php echo $j['id']; ?>" class="btn small danger" 
                               onclick="return confirm('Yakin hapus jadwal: <?php echo addslashes($j['kegiatan']); ?>?')">
                               🗑️ Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="no-data">
            <p>📭 Tidak ada jadwal yang ditemukan.</p>
            <a href="create.php" class="btn">Buat Jadwal Pertama</a>
        </div>
    <?php endif; ?>
    
    <div class="action-buttons">
        <a href="create.php" class="btn">➕ Tambah Jadwal Baru</a>
        <a href="index.php" class="btn secondary">🏠 Kembali ke Menu</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>