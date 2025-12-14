<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Pengelolaan Jadwal</title>
    <link rel="stylesheet" href="/jadwal-platform/assets/css/style.css">
    <!-- ATAU -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="container" style="background: #2c3e50 !important; padding: 10px 0 !important;">
            <div class="logo" style="background: #2c3e50 !important;">
                <img src="assets/images/logo.png" 
                     alt="Logo Platform Jadwal" 
                     style="height: 75px; width: auto;"> 
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="create.php">Buat Jadwal</a>
                    <a href="read.php">Lihat Jadwal</a>
                    <a href="search.php">Cari</a>
                    <a href="notifications.php" class="nav-notification">
                        🔔 Notifikasi
                        <?php
                        // Safe notification badge
                        $notif_count = 0;
                        if (file_exists(dirname(__DIR__) . '/config/database.php')) {
                            @include dirname(__DIR__) . '/config/database.php';
                            if (isset($pdo)) {
                                try {
                                    $stmt = $pdo->query("
                                        SELECT COUNT(*) FROM jadwal 
                                        WHERE (tanggal <= date('now', '+3 days') AND status != 'selesai')
                                        OR (tanggal < date('now') AND status != 'selesai')
                                    ");
                                    $notif_count = $stmt->fetchColumn();
                                } catch (Exception $e) {
                                    // Silent fail
                                    $notif_count = 0;
                                }
                            }
                        }
                        
                        if ($notif_count > 0) {
                            echo '<span class="notification-badge">' . $notif_count . '</span>';
                        }
                        ?>
                    </a>
                    <a href="export.php">Export</a>
                </div>
            </div>
        </nav>
    </header>
    <main>