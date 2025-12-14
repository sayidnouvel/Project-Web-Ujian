<?php 
include 'config/database.php';

// Get upcoming schedules (next 3 days)
$upcoming_sql = "
    SELECT * FROM jadwal 
    WHERE tanggal BETWEEN date('now') AND date('now', '+3 days') 
    AND status != 'selesai'
    ORDER BY tanggal ASC
";

// Get overdue schedules
$overdue_sql = "
    SELECT * FROM jadwal 
    WHERE tanggal < date('now') 
    AND status != 'selesai'
    ORDER BY tanggal ASC
";

$upcoming = $pdo->query($upcoming_sql)->fetchAll();
$overdue = $pdo->query($overdue_sql)->fetchAll();

$total_notifications = count($upcoming) + count($overdue);
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>🔔 Notifikasi & Pengingat</h1>
    
    <?php if ($total_notifications == 0): ?>
        <div class="no-notifications">
            <h3>🎉 Tidak ada notifikasi!</h3>
            <p>Semua jadwal sudah terkendali dengan baik.</p>
        </div>
    <?php endif; ?>
    
    <!-- Overdue Notifications -->
    <?php if (count($overdue) > 0): ?>
    <div class="notification-section overdue">
        <h3>⚠️ Jadwal Terlambat (<?php echo count($overdue); ?>)</h3>
        <div class="notification-list">
            <?php foreach ($overdue as $jadwal): ?>
            <div class="notification-item urgent">
                <div class="notification-icon">🚨</div>
                <div class="notification-content">
                    <h4><?php echo htmlspecialchars($jadwal['kegiatan']); ?></h4>
                    <p>Seharusnya: <?php echo date('d M Y', strtotime($jadwal['tanggal'])); ?></p>
                    <p class="notification-meta">
                        <span class="badge <?php echo $jadwal['kategori']; ?>"><?php echo $jadwal['kategori']; ?></span>
                        • Terlambat <?php echo floor((time() - strtotime($jadwal['tanggal'])) / (60 * 60 * 24)); ?> hari
                    </p>
                </div>
                <div class="notification-actions">
                    <a href="update.php?id=<?php echo $jadwal['id']; ?>" class="btn small">Update</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Upcoming Notifications -->
    <?php if (count($upcoming) > 0): ?>
    <div class="notification-section upcoming">
        <h3>📅 Mendatang (<?php echo count($upcoming); ?>)</h3>
        <div class="notification-list">
            <?php foreach ($upcoming as $jadwal): ?>
            <div class="notification-item">
                <div class="notification-icon">📢</div>
                <div class="notification-content">
                    <h4><?php echo htmlspecialchars($jadwal['kegiatan']); ?></h4>
                    <p><?php echo date('d M Y', strtotime($jadwal['tanggal'])); ?></p>
                    <p class="notification-meta">
                        <span class="badge <?php echo $jadwal['kategori']; ?>"><?php echo $jadwal['kategori']; ?></span>
                        • 
                        <?php 
                        $days_left = floor((strtotime($jadwal['tanggal']) - time()) / (60 * 60 * 24));
                        if ($days_left == 0) {
                            echo "Hari ini!";
                        } elseif ($days_left == 1) {
                            echo "Besok";
                        } else {
                            echo "$days_left hari lagi";
                        }
                        ?>
                    </p>
                </div>
                <div class="notification-actions">
                    <a href="update.php?id=<?php echo $jadwal['id']; ?>" class="btn small">Lihat</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="notification-stats">
        <div class="stat">
            <span class="stat-number"><?php echo count($overdue); ?></span>
            <span class="stat-label">Terlambat</span>
        </div>
        <div class="stat">
            <span class="stat-number"><?php echo count($upcoming); ?></span>
            <span class="stat-label">Mendatang</span>
        </div>
        <div class="stat">
            <span class="stat-number"><?php echo $total_notifications; ?></span>
            <span class="stat-label">Total Notifikasi</span>
        </div>
    </div>
</div>

<style>
.notification-section {
    margin: 30px 0;
}

.notification-section h3 {
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ecf0f1;
}

.notification-list {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.notification-item {
    display: flex;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #ecf0f1;
    gap: 15px;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.urgent {
    background: #fff5f5;
    border-left: 4px solid #e74c3c;
}

.notification-icon {
    font-size: 1.5rem;
}

.notification-content {
    flex: 1;
}

.notification-content h4 {
    margin: 0 0 5px 0;
    color: #2c3e50;
}

.notification-content p {
    margin: 0;
    color: #666;
}

.notification-meta {
    margin-top: 8px !important;
    font-size: 0.9rem;
}

.notification-actions {
    display: flex;
    gap: 8px;
}

.no-notifications {
    text-align: center;
    padding: 50px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.notification-stats {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 40px;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.stat {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: bold;
    color: #3498db;
}

.stat-label {
    font-size: 0.9rem;
    color: #666;
}
</style>

<?php include 'includes/footer.php'; ?>