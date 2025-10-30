<?php
session_start();
require_once '../config/database.php';

check_login();

// Ambil lapangan yang tersedia
$query_lapangan = "SELECT * FROM lapangan WHERE status = 'tersedia' ORDER BY jenis_olahraga, nama_lapangan";
$lapangan = mysqli_query($conn, $query_lapangan);

// Emoji olahraga
$emoji_olahraga = [
    'Futsal' => '⚽',
    'Basket' => '🏀',
    'Badminton' => '🏸',
    'Voli' => '🏐',
    'Tenis' => '🎾'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Booking Lapangan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-content">
            <a href="index.php" class="navbar-brand">⚽ Booking Lapangan</a>
            <div class="navbar-menu">
                <a href="index.php">Beranda</a>
                <a href="riwayat_booking.php">Riwayat Booking</a>
                <span style="color: #666;">Hi, <?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="../auth/logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">🏃‍♂️ Selamat Datang, <?php echo $_SESSION['nama_lengkap']; ?>!</div>
            <p style="color: #666; margin-bottom: 20px;">Pilih lapangan olahraga yang ingin Anda booking</p>
        </div>

        <!-- Grid Lapangan -->
        <div class="lapangan-grid">
            <?php while ($row = mysqli_fetch_assoc($lapangan)): ?>
                <?php
                // Cek apakah ada booking aktif untuk hari ini
                $today = date('Y-m-d');
                $lapangan_id = $row['id'];
                $cek_booking = mysqli_query($conn, "SELECT COUNT(*) as total FROM booking 
                                                     WHERE lapangan_id = '$lapangan_id' 
                                                     AND tanggal_booking = '$today' 
                                                     AND status_booking IN ('pending', 'approved')");
                $booking_data = mysqli_fetch_assoc($cek_booking);
                $is_booked_today = $booking_data['total'] > 0;
                ?>
                
                <div class="lapangan-card">
                    <div class="lapangan-image">
                        <?php if ($row['foto'] && file_exists('../uploads/lapangan/' . $row['foto'])): ?>
                            <img src="../uploads/lapangan/<?php echo $row['foto']; ?>" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?php echo isset($emoji_olahraga[$row['jenis_olahraga']]) ? $emoji_olahraga[$row['jenis_olahraga']] : '🏅'; ?>
                        <?php endif; ?>
                    </div>
                    <div class="lapangan-body">
                        <div class="lapangan-title"><?php echo $row['nama_lapangan']; ?></div>
                        <div class="lapangan-info">📍 <?php echo $row['jenis_olahraga']; ?></div>
                        <div class="lapangan-info">📝 <?php echo $row['deskripsi']; ?></div>
                        <div class="lapangan-price"><?php echo format_rupiah($row['harga_per_jam']); ?>/jam</div>
                        
                        <?php if ($is_booked_today): ?>
                            <span class="badge badge-booked" style="display: block; text-align: center; margin-bottom: 10px;">
                                🔒 ADA BOOKING HARI INI
                            </span>
                        <?php endif; ?>
                        
                        <a href="booking.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="width: 100%;">
                            Booking Sekarang
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>