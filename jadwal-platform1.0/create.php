<?php 
include 'config/database.php';

$success = "";
$error = "";

if ($_POST) {
    $tanggal = $_POST['tanggal'];
    $kegiatan = $_POST['kegiatan'];
    $kategori = $_POST['kategori'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];
    $gambar = ""; // Default kosong
    
    // Handle file upload
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $gambar_name = $_FILES['gambar']['name'];
        $gambar_tmp = $_FILES['gambar']['tmp_name'];
        $gambar_size = $_FILES['gambar']['size'];
        
        // Validasi file
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $file_type = $_FILES['gambar']['type'];
        $file_extension = strtolower(pathinfo($gambar_name, PATHINFO_EXTENSION));
        
        // Cek type file dan size
        if(in_array($file_type, $allowed_types) && in_array($file_extension, ['jpg','jpeg','png','gif']) && $gambar_size < 5000000) {
            
            // Generate unique filename
            $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
            $upload_dir = 'assets/uploads/';
            
            // Create upload directory if not exists
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $gambar_path = $upload_dir . $new_filename;
            
            if(move_uploaded_file($gambar_tmp, $gambar_path)) {
                $gambar = $gambar_path;
                $success .= " 📷 Gambar berhasil diupload!";
            }
        } else {
            $error .= " ❌ File gambar tidak valid (max 5MB, format: JPG, PNG, GIF)";
        }
    }
    
    try {
        $sql = "INSERT INTO jadwal (tanggal, kegiatan, kategori, status, keterangan, gambar) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$tanggal, $kegiatan, $kategori, $status, $keterangan, $gambar])) {
            $success = "✅ Jadwal berhasil ditambahkan!" . (isset($success) ? $success : '');
            
            // Reset form values
            $_POST = array();
        }
    } catch(PDOException $e) {
        $error = "❌ Error: " . $e->getMessage();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>📅 Buat Jadwal Baru</h2>
    <p>Isi form berikut untuk menambahkan jadwal aktivitas baru</p>
    
    <?php if ($success): ?>
        <div class="alert success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <!-- TAMBAH enctype="multipart/form-data" di form -->
    <form method="POST" class="form" enctype="multipart/form-data">
        <div class="form-group">
            <label for="tanggal">Tanggal Kegiatan:</label>
            <input type="date" id="tanggal" name="tanggal" 
                   value="<?php echo isset($_POST['tanggal']) ? $_POST['tanggal'] : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="kegiatan">Nama Kegiatan:</label>
            <input type="text" id="kegiatan" name="kegiatan" 
                   value="<?php echo isset($_POST['kegiatan']) ? htmlspecialchars($_POST['kegiatan']) : ''; ?>" 
                   placeholder="Contoh: Meeting Tim, Presentasi, Olahraga" required>
        </div>
        
        <div class="form-group">
            <label for="kategori">Kategori:</label>
            <select id="kategori" name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="harian" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'harian') ? 'selected' : ''; ?>>Harian</option>
                <option value="mingguan" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'mingguan') ? 'selected' : ''; ?>>Mingguan</option>
                <option value="bulanan" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'bulanan') ? 'selected' : ''; ?>>Bulanan</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="belum" <?php echo (isset($_POST['status']) && $_POST['status'] == 'belum') ? 'selected' : ''; ?>>Belum Dilakukan</option>
                <option value="proses" <?php echo (isset($_POST['status']) && $_POST['status'] == 'proses') ? 'selected' : ''; ?>>Sedang Proses</option>
                <option value="selesai" <?php echo (isset($_POST['status']) && $_POST['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
            </select>
        </div>
        
        <!-- INPUT FILE UPLOAD - PASTIKAN DI DALAM FORM -->
        <div class="form-group">
            <label for="gambar">Upload Gambar (Opsional):</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            <small>Format: JPG, PNG, GIF (Max 5MB)</small>
        </div>
        
        <div class="form-group">
            <label for="keterangan">Keterangan (Opsional):</label>
            <textarea id="keterangan" name="keterangan" 
                      placeholder="Tambahkan detail atau catatan penting..."><?php echo isset($_POST['keterangan']) ? htmlspecialchars($_POST['keterangan']) : ''; ?></textarea>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn">💾 Simpan Jadwal</button>
            <a href="index.php" class="btn secondary">← Kembali ke Menu</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>