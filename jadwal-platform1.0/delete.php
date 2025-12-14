<?php
include 'config/database.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Ambil data dulu untuk konfirmasi
    $stmt = $pdo->prepare("SELECT * FROM jadwal WHERE id = ?");
    $stmt->execute([$id]);
    $jadwal = $stmt->fetch();
    
    if ($jadwal) {
        // Hapus data
        $stmt = $pdo->prepare("DELETE FROM jadwal WHERE id = ?");
        $stmt->execute([$id]);
        
        // Redirect dengan pesan sukses
        header("Location: read.php?deleted=1");
        exit();
    }
}

// Jika error, redirect ke read.php
header("Location: read.php");
exit();
?>