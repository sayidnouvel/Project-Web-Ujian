<?php

if (!class_exists('SQLiteDatabase')) {
    class SQLiteDatabase {
        private $db_file = "database/jadwal.db";
        private $pdo;
        
        public function __construct() {
            try {
                
                if (!is_dir('database')) {
                    mkdir('database', 0777, true);
                }
                
                $this->pdo = new PDO("sqlite:" . $this->db_file);
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                $this->createTables();
                
            } catch(PDOException $e) {
                die("Koneksi database gagal: " . $e->getMessage());
            }
        }
        
        private function createTables() {
            $sql = "CREATE TABLE IF NOT EXISTS jadwal (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                tanggal DATE NOT NULL,
                kegiatan TEXT NOT NULL,
                kategori TEXT CHECK(kategori IN ('harian', 'mingguan', 'bulanan')) NOT NULL,
                status TEXT CHECK(status IN ('belum', 'proses', 'selesai')) DEFAULT 'belum',
                keterangan TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )";
            
            $this->pdo->exec($sql);
        }
        
        public function getConnection() {
            return $this->pdo;
        }
    }
}


if (!isset($database)) {
    $database = new SQLiteDatabase();
    $pdo = $database->getConnection();
}
?>