<?php
session_start();
require_once '../config/database.php';

check_login();
check_admin();

$success = '';
$error = '';

// Hapus User
if (isset($_GET['hapus'])) {
    $id = clean_input($_GET['hapus']);
    
    // Tidak bisa hapus diri sendiri
    if ($id == $_SESSION['user_id']) {
        $error = "Tidak dapat menghapus akun Anda sendiri!";
    } else {
        $query = "DELETE FROM users WHERE id = '$id'";
        if (mysqli_query($conn, $query)) {
            $success = "User berhasil dihapus!";
        } else {
            $error = "Gagal menghapus user!";
        }
    }
}

// Ambil data user
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Admin</title>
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
            <div class="card-header">👥 Daftar User</div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($users)): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['nama_lengkap']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['no_telepon']; ?></td>
                        <td>
                            <span class="badge <?php echo $row['role'] == 'admin' ? 'badge-danger' : 'badge-info'; ?>">
                                <?php echo strtoupper($row['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                        <td>
                            <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                <a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                            <?php else: ?>
                                <span style="color: #999; font-size: 12px;">Akun Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
    </style>
</body>
</html>