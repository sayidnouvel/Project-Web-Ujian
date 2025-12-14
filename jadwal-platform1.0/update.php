<?php 
include 'config/database.php';

$id = $_GET['id'] ?? null;
$error = "";
$success = "";

// Ambil data existing
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM jadwal WHERE id = ?");
    $stmt->execute([$id]);
    $jadwal = $stmt->fetch();
    
    if (!$jadwal) {
        $error = "Jadwal tidak ditemukan!";
    }
} else {
    $error = "ID jadwal tidak valid!";
}

// Process update
if ($_POST && !$error) {
    $tanggal = $_POST['tanggal'];
    $kegiatan = $_POST['kegiatan'];
    $kategori = $_POST['kategori'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];
    
    try {
        $sql = "UPDATE jadwal SET tanggal = ?, kegiatan = ?, kategori = ?, status = ?, keterangan = ? 
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$tanggal, $kegiatan, $kategori, $status, $keterangan, $id])) {
            $success = "✅ Jadwal berhasil diperbarui!";
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM jadwal WHERE id = ?");
            $stmt->execute([$id]);
            $jadwal = $stmt->fetch();
        }
    } catch(PDOException $e) {
        $error = "❌ Error: " . $e->getMessage();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>✏️ Edit Jadwal</h2>
    
    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
        <a href="read.php" class="btn">← Kembali ke Daftar Jadwal</a>
    <?php elseif ($jadwal): ?>
        
        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="form">
            <div class="form-group">
                <label>Tanggal Kegiatan:</label>
                <input type="date" name="tanggal" 
                    value="<?php echo $jadwal['tanggal']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Nama Kegiatan:</label>
                <input type="text" name="kegiatan" 
                    value="<?php echo htmlspecialchars($jadwal['kegiatan']); ?>" 
                    placeholder="Nama kegiatan" required>
            </div>
            
            <div class="form-group">
                <label>Kategori:</label>
                <select name="kategori" required>
                    <option value="harian" <?php echo $jadwal['kategori'] == 'harian' ? 'selected' : ''; ?>>Harian</option>
                    <option value="mingguan" <?php echo $jadwal['kategori'] == 'mingguan' ? 'selected' : ''; ?>>Mingguan</option>
                    <option value="bulanan" <?php echo $jadwal['kategori'] == 'bulanan' ? 'selected' : ''; ?>>Bulanan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Status:</label>
                <select name="status" required>
                    <option value="belum" <?php echo $jadwal['status'] == 'belum' ? 'selected' : ''; ?>>Belum Dilakukan</option>
                    <option value="proses" <?php echo $jadwal['status'] == 'proses' ? 'selected' : ''; ?>>Sedang Proses</option>
                    <option value="selesai" <?php echo $jadwal['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="gambar">Upload Gambar</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                <small>Format: JPG, PNG, GIF (Max 5MB)</small>
            </div>

            <div class="form-group">
                <label>Keterangan:</label>
                <textarea name="keterangan" placeholder="Keterangan tambahan..."><?php echo htmlspecialchars($jadwal['keterangan']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn">💾 Update Jadwal</button>
                <a href="read.php" class="btn secondary">❌ Batal</a>
            </div>
        </form>
        
    <?php endif; ?>
</div>


<?php include 'includes/footer.php'; ?>