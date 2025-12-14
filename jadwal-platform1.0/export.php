<?php 
include 'config/database.php';

if (isset($_GET['type'])) {
    $type = $_GET['type'];
    
    // Get data based on type
    $sql = "SELECT * FROM jadwal";
    if ($type == 'harian') {
        $sql .= " WHERE kategori = 'harian'";
    } elseif ($type == 'mingguan') {
        $sql .= " WHERE kategori = 'mingguan'";
    } elseif ($type == 'bulanan') {
        $sql .= " WHERE kategori = 'bulanan'";
    } elseif ($type == 'selesai') {
        $sql .= " WHERE status = 'selesai'";
    }
    $sql .= " ORDER BY tanggal DESC";
    
    $stmt = $pdo->query($sql);
    $data = $stmt->fetchAll();
    
    // Set headers for download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="jadwal_export_' . $type . '_' . date('Y-m-d') . '.csv"');
    
    // Create CSV output
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fputs($output, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));
    
    // Headers
    fputcsv($output, ['ID', 'Tanggal', 'Kegiatan', 'Kategori', 'Status', 'Keterangan', 'Dibuat Pada']);
    
    // Data
    foreach ($data as $row) {
        fputcsv($output, [
            $row['id'],
            $row['tanggal'],
            $row['kegiatan'],
            $row['kategori'],
            $row['status'],
            $row['keterangan'],
            $row['created_at']
        ]);
    }
    
    fclose($output);
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>📤 Export Data Jadwal</h1>
    <p>Pilih jenis data yang ingin di-export:</p>
    
    <div class="export-options">
        <div class="export-card">
            <h3>📅 Semua Data</h3>
            <p>Export semua jadwal dalam sistem</p>
            <a href="export.php?type=all" class="btn">📥 Download CSV</a>
        </div>
        
        <div class="export-card">
            <h3>📝 Harian</h3>
            <p>Export hanya jadwal harian</p>
            <a href="export.php?type=harian" class="btn">📥 Download CSV</a>
        </div>
        
        <div class="export-card">
            <h3>📊 Mingguan</h3>
            <p>Export hanya jadwal mingguan</p>
            <a href="export.php?type=mingguan" class="btn">📥 Download CSV</a>
        </div>
        
        <div class="export-card">
            <h3>📈 Bulanan</h3>
            <p>Export hanya jadwal bulanan</p>
            <a href="export.php?type=bulanan" class="btn">📥 Download CSV</a>
        </div>
        
        <div class="export-card">
            <h3>✅ Selesai</h3>
            <p>Export jadwal yang sudah selesai</p>
            <a href="export.php?type=selesai" class="btn">📥 Download CSV</a>
        </div>
    </div>
    
    <div class="export-info">
        <h3>💡 Informasi Export</h3>
        <ul>
            <li>Data akan di-download dalam format CSV</li>
            <li>Dapat dibuka dengan Excel, Google Sheets, atau text editor</li>
            <li>File mengandung semua informasi jadwal</li>
            <li>Format tanggal: YYYY-MM-DD</li>
        </ul>
    </div>
</div>

<style>
.export-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.export-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
    border-top: 4px solid #3498db;
}

.export-card h3 {
    margin-bottom: 10px;
    color: #2c3e50;
}

.export-card p {
    color: #666;
    margin-bottom: 20px;
}

.export-info {
    background: #e3f2fd;
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
}

.export-info h3 {
    margin-top: 0;
}

.export-info ul {
    margin: 10px 0 0 20px;
}
</style>

<?php include 'includes/footer.php'; ?>