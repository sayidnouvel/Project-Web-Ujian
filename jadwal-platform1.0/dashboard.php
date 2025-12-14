<?php 
include 'config/database.php';

// Get statistics
$total_jadwal = $pdo->query("SELECT COUNT(*) FROM jadwal")->fetchColumn();
$jadwal_selesai = $pdo->query("SELECT COUNT(*) FROM jadwal WHERE status = 'selesai'")->fetchColumn();
$jadwal_belum = $pdo->query("SELECT COUNT(*) FROM jadwal WHERE status = 'belum'")->fetchColumn();
$jadwal_proses = $pdo->query("SELECT COUNT(*) FROM jadwal WHERE status = 'proses'")->fetchColumn();

// Kategori statistics
$kategori_stats = $pdo->query("SELECT kategori, COUNT(*) as total FROM jadwal GROUP BY kategori")->fetchAll();

// Recent activities
$recent_jadwal = $pdo->query("SELECT * FROM jadwal ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Monthly stats
$monthly_stats = $pdo->query("
    SELECT strftime('%Y-%m', tanggal) as bulan, COUNT(*) as total 
    FROM jadwal 
    GROUP BY strftime('%Y-%m', tanggal) 
    ORDER BY bulan DESC 
    LIMIT 6
")->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>📊 Dashboard Statistik</h1>
    
    <!-- Summary Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-info">
                <h3><?php echo $total_jadwal; ?></h3>
                <p>Total Jadwal</p>
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <h3><?php echo $jadwal_selesai; ?></h3>
                <p>Selesai</p>
            </div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">🔄</div>
            <div class="stat-info">
                <h3><?php echo $jadwal_proses; ?></h3>
                <p>Proses</p>
            </div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <h3><?php echo $jadwal_belum; ?></h3>
                <p>Belum</p>
            </div>
        </div>
    </div>

    <div class="dashboard-content">
        <!-- Kategori Distribution -->
        <div class="dashboard-section">
            <h3>📈 Distribusi Kategori</h3>
            <div class="chart-container">
                <?php foreach ($kategori_stats as $stat): ?>
                <div class="chart-item">
                    <div class="chart-label">
                        <span class="badge <?php echo $stat['kategori']; ?>">
                            <?php echo ucfirst($stat['kategori']); ?>
                        </span>
                        <span class="chart-value"><?php echo $stat['total']; ?> jadwal</span>
                    </div>
                    <div class="chart-bar">
                        <div class="chart-fill" style="width: <?php echo ($stat['total'] / max(1, $total_jadwal)) * 100; ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Recent Activities -->
<div class="dashboard-section">
    <h3>🕐 Aktivitas Terbaru</h3>
    <div class="recent-list">
        <?php foreach ($recent_jadwal as $jadwal): ?>
        <div class="recent-item">
            <!-- TAMBAH GAMBAR DI SINI -->
            <?php if(!empty($jadwal['gambar'])): ?>
            <div class="recent-image">
                <img src="<?php echo $jadwal['gambar']; ?>" 
                     alt="Gambar <?php echo htmlspecialchars($jadwal['kegiatan']); ?>" 
                     class="activity-thumbnail">
            </div>
            <?php else: ?>
            <div class="recent-image no-image">
                <span>📷</span>
            </div>
            <?php endif; ?>
            
            <div class="recent-info">
                <strong><?php echo htmlspecialchars($jadwal['kegiatan']); ?></strong>
                <span class="recent-date"><?php echo date('d M Y', strtotime($jadwal['tanggal'])); ?></span>
                <?php if(!empty($jadwal['keterangan'])): ?>
                <p class="recent-desc"><?php echo htmlspecialchars(substr($jadwal['keterangan'], 0, 50)); ?>...</p>
                <?php endif; ?>
            </div>
            <div class="recent-meta">
                <span class="badge <?php echo $jadwal['kategori']; ?>"><?php echo $jadwal['kategori']; ?></span>
                <span class="status <?php echo $jadwal['status']; ?>"><?php echo $jadwal['status']; ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 15px;
    border-left: 5px solid #3498db;
}

.stat-card.success { border-left-color: #27ae60; }
.stat-card.warning { border-left-color: #f39c12; }
.stat-card.danger { border-left-color: #e74c3c; }

.stat-icon {
    font-size: 2.5rem;
}

.stat-info h3 {
    font-size: 2rem;
    margin: 0;
    color: #2c3e50;
}

.stat-info p {
    margin: 5px 0 0 0;
    color: #666;
}

.dashboard-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-top: 30px;
}

.dashboard-section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.chart-container {
    margin-top: 15px;
}

.chart-item {
    margin-bottom: 15px;
}

.chart-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
}

.chart-bar {
    background: #ecf0f1;
    height: 8px;
    border-radius: 4px;
    overflow: hidden;
}

.chart-fill {
    background: #3498db;
    height: 100%;
    transition: width 0.3s ease;
}

.recent-list {
    margin-top: 15px;
}

/* CSS untuk gambar - UKURAN 60px */
.recent-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 15px 0;
    border-bottom: 1px solid #ecf0f1;
    gap: 15px;
}

.recent-image {
    flex-shrink: 0;
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e9ecef;
}

.recent-image.no-image {
    background: #f8f9fa;
    color: #adb5bd;
    font-size: 1.5rem;
}

.activity-thumbnail {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.recent-info {
    flex: 1;
    min-width: 0;
}

.recent-info strong {
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 0.95rem;
    margin-bottom: 2px;
}

.recent-date {
    display: block;
    font-size: 0.8rem;
    color: #666;
    margin-bottom: 3px;
}

.recent-desc {
    font-size: 0.8rem;
    color: #666;
    margin: 0;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.recent-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
    align-items: flex-end;
    flex-shrink: 0;
}

.recent-item:last-child {
    border-bottom: none;
}

@media (max-width: 768px) {
    .dashboard-content {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .recent-item {
        flex-wrap: nowrap;
    }
    
    .recent-image {
        width: 50px;
        height: 50px;
    }
}
</style>


<?php include 'includes/footer.php'; ?>