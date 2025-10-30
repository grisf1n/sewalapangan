<?php
session_start();
require_once '../config/database.php';

check_login();
check_admin();

// Ambil statistik
$total_lapangan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lapangan"));
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role = 'user'"));
$booking_pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM booking WHERE status_booking = 'pending'"));
$booking_hari_ini = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM booking WHERE tanggal_booking = CURDATE() AND status_booking = 'approved'"));

// Ambil booking terbaru
$query_booking = "SELECT b.*, u.nama_lengkap, l.nama_lapangan 
                  FROM booking b
                  JOIN users u ON b.user_id = u.id
                  JOIN lapangan l ON b.lapangan_id = l.id
                  ORDER BY b.created_at DESC
                  LIMIT 5";
$booking_terbaru = mysqli_query($conn, $query_booking);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Booking Lapangan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-content">
            <a href="index.php" class="navbar-brand">⚽ Booking Lapangan</a>
            <div class="navbar-menu">
                <a href="index.php">Dashboard</a>
                <a href="kelola_lapangan.php">Kelola Lapangan</a>
                <a href="kelola_booking.php">Kelola Booking</a>
                <a href="kelola_user.php">Kelola User</a>
                <span style="color: #666;">Hi, <?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="../auth/logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">📊 Dashboard Admin</div>
            
            <!-- Statistik -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Total Lapangan</div>
                    <div class="stat-value"><?php echo $total_lapangan; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-title">Total User</div>
                    <div class="stat-value"><?php echo $total_user; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-title">Booking Pending</div>
                    <div class="stat-value"><?php echo $booking_pending; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-title">Booking Hari Ini</div>
                    <div class="stat-value"><?php echo $booking_hari_ini; ?></div>
                </div>
            </div>
        </div>

        <!-- Booking Terbaru -->
        <div class="card">
            <div class="card-header">📋 Booking Terbaru</div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($booking_terbaru)): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nama_lengkap']; ?></td>
                        <td><?php echo $row['nama_lapangan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_booking'])); ?></td>
                        <td><?php echo substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5); ?></td>
                        <td>
                            <?php
                            $badge = '';
                            switch($row['status_booking']) {
                                case 'pending': $badge = 'badge-warning'; break;
                                case 'approved': $badge = 'badge-success'; break;
                                case 'rejected': $badge = 'badge-danger'; break;
                                case 'selesai': $badge = 'badge-info'; break;
                            }
                            ?>
                            <span class="badge <?php echo $badge; ?>">
                                <?php echo strtoupper($row['status_booking']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="kelola_booking.php" class="btn btn-primary">Lihat Semua Booking</a>
            </div>
        </div>
    </div>
</body>
</html>