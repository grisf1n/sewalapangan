<?php
session_start();
require_once '../config/database.php';

check_login();

// Ambil riwayat booking user
$user_id = $_SESSION['user_id'];
$query = "SELECT b.*, l.nama_lapangan, l.jenis_olahraga 
          FROM booking b
          JOIN lapangan l ON b.lapangan_id = l.id
          WHERE b.user_id = '$user_id'
          ORDER BY b.created_at DESC";
$bookings = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - User</title>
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
            <div class="card-header">📋 Riwayat Booking Saya</div>
            
            <?php if (mysqli_num_rows($bookings) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($bookings)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo $row['nama_lapangan']; ?></strong><br>
                                    <small style="color: #666;"><?php echo $row['jenis_olahraga']; ?></small>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_booking'])); ?></td>
                                <td><?php echo substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5); ?></td>
                                <td><?php echo format_rupiah($row['total_harga']); ?></td>
                                <td>
                                    <?php
                                    $badge = '';
                                    $text = '';
                                    switch($row['status_booking']) {
                                        case 'pending': 
                                            $badge = 'badge-warning';
                                            $text = '⏳ PENDING';
                                            break;
                                        case 'approved': 
                                            $badge = 'badge-success';
                                            $text = '✓ DISETUJUI';
                                            break;
                                        case 'rejected': 
                                            $badge = 'badge-danger';
                                            $text = '✗ DITOLAK';
                                            break;
                                        case 'selesai': 
                                            $badge = 'badge-info';
                                            $text = '✓ SELESAI';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $badge; ?>">
                                        <?php echo $text; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['catatan'] ? $row['catatan'] : '-'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 50px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">📭</div>
                    <h3 style="color: #666; margin-bottom: 15px;">Belum Ada Riwayat Booking</h3>
                    <p style="color: #999; margin-bottom: 20px;">Anda belum pernah melakukan booking lapangan</p>
                    <a href="index.php" class="btn btn-primary">Booking Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Info Status -->
        <div class="card">
            <div class="card-header">ℹ️ Keterangan Status</div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <span class="badge badge-warning">⏳ PENDING</span>
                    <p style="margin-top: 8px; color: #666; font-size: 14px;">Menunggu persetujuan admin</p>
                </div>
                <div>
                    <span class="badge badge-success">✓ DISETUJUI</span>
                    <p style="margin-top: 8px; color: #666; font-size: 14px;">Booking telah disetujui</p>
                </div>
                <div>
                    <span class="badge badge-danger">✗ DITOLAK</span>
                    <p style="margin-top: 8px; color: #666; font-size: 14px;">Booking ditolak oleh admin</p>
                </div>
                <div>
                    <span class="badge badge-info">✓ SELESAI</span>
                    <p style="margin-top: 8px; color: #666; font-size: 14px;">Booking telah selesai</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>