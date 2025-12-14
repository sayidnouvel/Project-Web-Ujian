<?php include 'includes/header-simple.php'; ?>

<div class="container">
    <div class="welcome-section">
        <h1>Platform Pengelolaan Jadwal</h1>
        <p class="subtitle">Atur aktivitas harian, mingguan, dan bulanan dengan mudah dan efisien</p>
    </div>
    
    <div class="menu-grid">
        <div class="menu-card">
            <h3>📅 Buat Jadwal Baru</h3>
            <p>Tambah aktivitas harian, mingguan, atau bulanan dengan form yang mudah diisi</p>
            <a href="create.php" class="btn">Buat Jadwal</a>
        </div>
        
        <div class="menu-card">
            <h3>👁️ Lihat Semua Jadwal</h3>
            <p>Lihat dan kelola semua jadwal yang sudah dibuat dalam tabel yang terorganisir</p>
            <a href="read.php" class="btn">Lihat Jadwal</a>
        </div>
        
        <div class="menu-card">
            <h3>🔍 Cari Jadwal</h3>
            <p>Cari jadwal spesifik berdasarkan kata kunci, tanggal, atau kategori</p>
            <a href="search.php" class="btn">Cari Jadwal</a>
        </div>
    </div>
    
    <div class="features">
        <h2>Fitur Utama</h2>
        <div class="feature-list">
            <div class="feature-item">
                <strong>✅ Input Mudah</strong> - Form sederhana untuk menambah jadwal
            </div>
            <div class="feature-item">
                <strong>✅ Filter Cepat</strong> - Lihat jadwal berdasarkan kategori
            </div>
            <div class="feature-item">
                <strong>✅ Edit & Hapus</strong> - Kelola jadwal dengan mudah
            </div>
            <div class="feature-item">
                <strong>✅ Tabel Responsif</strong> - Tampilan optimal di semua device
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>