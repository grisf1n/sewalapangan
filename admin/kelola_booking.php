<?php
session_start();
require_once '../config/database.php';

check_login();
check_admin();

$success = '';
$error = '';

// Approve Booking
if (isset($_GET['approve'])) {
    $id = clean_input($_GET['approve']);
    $query = "UPDATE booking SET status_booking = 'approved' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Booking berhasil diapprove!";
    } else {
        $error = "Gagal approve booking!";
    }
}

// Reject Booking
if (isset($_GET['reject'])) {
    $id = clean_input($_GET['reject']);
    $query = "UPDATE booking SET status_booking = 'rejected' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Booking berhasil direject!";
    } else {
        $error = "Gagal reject booking!";
    }
}

// Selesai Booking
if (isset($_GET['selesai'])) {
    $id = clean_input($_GET['selesai']);
    $query = "UPDATE booking SET status_booking = 'selesai' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Booking telah diselesaikan!";
    } else {
        $error = "Gagal menyelesaikan booking!";
    }
}

// Hapus Booking
if (isset($_GET['hapus'])) {
    $id = clean_input($_GET['hapus']);
    $query = "DELETE FROM booking WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Booking berhasil dihapus!";
    } else {
        $error = "Gagal menghapus booking!";
    }
}

// Filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';

$query_booking = "SELECT b.*, u.nama_lengkap, u.no_telepon, l.nama_lapangan, l.jenis_olahraga 
                  FROM booking b
                  JOIN users u ON b.user_id = u.id
                  JOIN lapangan l ON b.lapangan_id = l.id";

if ($filter != 'semua') {
    $query_booking .= " WHERE b.status_booking = '$filter'";
}

$query_booking .= " ORDER BY b.created_at DESC";

$booking = mysqli_query($conn, $query_booking);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Booking - Admin</title>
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
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">📋 Kelola Booking</div>
            
            <!-- Filter -->
            <div style="margin-bottom: 20px;">
                <a href="?filter=semua" class="btn <?php echo $filter == 'semua' ? 'btn-primary' : 'btn-info'; ?>">Semua</a>
                <a href="?filter=pending" class="btn <?php echo $filter == 'pending' ? 'btn-primary' : 'btn-warning'; ?>">Pending</a>
                <a href="?filter=approved" class="btn <?php echo $filter == 'approved' ? 'btn-primary' : 'btn-success'; ?>">Approved</a>
                <a href="?filter=rejected" class="btn <?php echo $filter == 'rejected' ? 'btn-primary' : 'btn-danger'; ?>">Rejected</a>
                <a href="?filter=selesai" class="btn <?php echo $filter == 'selesai' ? 'btn-primary' : 'btn-info'; ?>">Selesai</a>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>No. Telepon</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($booking)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['nama_lengkap']; ?></td>
                            <td><?php echo $row['no_telepon']; ?></td>
                            <td>
                                <?php echo $row['nama_lapangan']; ?><br>
                                <small style="color: #666;"><?php echo $row['jenis_olahraga']; ?></small>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_booking'])); ?></td>
                            <td><?php echo substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5); ?></td>
                            <td><?php echo format_rupiah($row['total_harga']); ?></td>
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
                            <td>
                                <?php if ($row['status_booking'] == 'pending'): ?>
                                    <a href="?approve=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>" 
                                       class="btn btn-success btn-sm" 
                                       onclick="return confirm('Approve booking ini?')">✓ Approve</a>
                                    <a href="?reject=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Reject booking ini?')">✗ Reject</a>
                                <?php elseif ($row['status_booking'] == 'approved'): ?>
                                    <a href="?selesai=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>" 
                                       class="btn btn-info btn-sm" 
                                       onclick="return confirm('Tandai booking ini selesai?')">✓ Selesai</a>
                                <?php endif; ?>
                                
                                <a href="?hapus=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus booking ini?')">🗑 Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if (mysqli_num_rows($booking) == 0): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 30px;">
                                Tidak ada data booking
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            margin: 2px;
            display: inline-block;
        }
    </style>
</body>
</html>