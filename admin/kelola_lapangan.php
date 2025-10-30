<?php
session_start();
require_once '../config/database.php';

check_login();
check_admin();

$success = '';
$error = '';

// Tambah Lapangan
if (isset($_POST['tambah'])) {
    $nama_lapangan = clean_input($_POST['nama_lapangan']);
    $jenis_olahraga = clean_input($_POST['jenis_olahraga']);
    $harga_per_jam = clean_input($_POST['harga_per_jam']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $status = clean_input($_POST['status']);
    
    // Upload foto
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'lapangan_' . time() . '.' . $ext;
            $upload_path = '../uploads/lapangan/' . $new_filename;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                $foto = $new_filename;
            }
        }
    }
    
    $query = "INSERT INTO lapangan (nama_lapangan, jenis_olahraga, harga_per_jam, deskripsi, foto, status) 
              VALUES ('$nama_lapangan', '$jenis_olahraga', '$harga_per_jam', '$deskripsi', '$foto', '$status')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Lapangan berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan lapangan!";
    }
}

// Update Lapangan
if (isset($_POST['update'])) {
    $id = clean_input($_POST['id']);
    $nama_lapangan = clean_input($_POST['nama_lapangan']);
    $jenis_olahraga = clean_input($_POST['jenis_olahraga']);
    $harga_per_jam = clean_input($_POST['harga_per_jam']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $status = clean_input($_POST['status']);
    
    // Ambil foto lama
    $old_foto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM lapangan WHERE id='$id'"))['foto'];
    $foto = $old_foto;
    
    // Upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'lapangan_' . time() . '.' . $ext;
            $upload_path = '../uploads/lapangan/' . $new_filename;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                // Hapus foto lama
                if ($old_foto && file_exists('../uploads/lapangan/' . $old_foto)) {
                    unlink('../uploads/lapangan/' . $old_foto);
                }
                $foto = $new_filename;
            }
        }
    }
    
    $query = "UPDATE lapangan SET 
              nama_lapangan = '$nama_lapangan',
              jenis_olahraga = '$jenis_olahraga',
              harga_per_jam = '$harga_per_jam',
              deskripsi = '$deskripsi',
              foto = '$foto',
              status = '$status'
              WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Lapangan berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate lapangan!";
    }
}

// Hapus Lapangan
if (isset($_GET['hapus'])) {
    $id = clean_input($_GET['hapus']);
    
    // Cek apakah ada booking aktif
    $cek_booking = mysqli_query($conn, "SELECT * FROM booking WHERE lapangan_id = '$id' AND status_booking IN ('pending', 'approved')");
    
    if (mysqli_num_rows($cek_booking) > 0) {
        $error = "Tidak dapat menghapus lapangan yang masih memiliki booking aktif!";
    } else {
        // Hapus foto
        $foto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM lapangan WHERE id='$id'"))['foto'];
        if ($foto && file_exists('../uploads/lapangan/' . $foto)) {
            unlink('../uploads/lapangan/' . $foto);
        }
        
        $query = "DELETE FROM lapangan WHERE id = '$id'";
        if (mysqli_query($conn, $query)) {
            $success = "Lapangan berhasil dihapus!";
        } else {
            $error = "Gagal menghapus lapangan!";
        }
    }
}

// Ambil data lapangan
$lapangan = mysqli_query($conn, "SELECT * FROM lapangan ORDER BY created_at DESC");

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $edit_result = mysqli_query($conn, "SELECT * FROM lapangan WHERE id = '$id'");
    $edit_data = mysqli_fetch_assoc($edit_result);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Lapangan - Admin</title>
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

        <!-- Form Tambah/Edit Lapangan -->
        <div class="card">
            <div class="card-header">
                <?php echo $edit_data ? '✏️ Edit Lapangan' : '➕ Tambah Lapangan Baru'; ?>
            </div>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" class="form-control" 
                           value="<?php echo $edit_data ? $edit_data['nama_lapangan'] : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Jenis Olahraga</label>
                    <select name="jenis_olahraga" class="form-control" required>
                        <option value="">Pilih Jenis Olahraga</option>
                        <option value="Futsal" <?php echo ($edit_data && $edit_data['jenis_olahraga'] == 'Futsal') ? 'selected' : ''; ?>>Futsal</option>
                        <option value="Basket" <?php echo ($edit_data && $edit_data['jenis_olahraga'] == 'Basket') ? 'selected' : ''; ?>>Basket</option>
                        <option value="Badminton" <?php echo ($edit_data && $edit_data['jenis_olahraga'] == 'Badminton') ? 'selected' : ''; ?>>Badminton</option>
                        <option value="Voli" <?php echo ($edit_data && $edit_data['jenis_olahraga'] == 'Voli') ? 'selected' : ''; ?>>Voli</option>
                        <option value="Tenis" <?php echo ($edit_data && $edit_data['jenis_olahraga'] == 'Tenis') ? 'selected' : ''; ?>>Tenis</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Harga Per Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" class="form-control" 
                           value="<?php echo $edit_data ? $edit_data['harga_per_jam'] : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?php echo $edit_data ? $edit_data['deskripsi'] : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Foto Lapangan</label>
                    <?php if ($edit_data && $edit_data['foto']): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="../uploads/lapangan/<?php echo $edit_data['foto']; ?>" 
                                 style="width: 200px; height: 150px; object-fit: cover; border-radius: 8px;">
                            <p style="font-size: 12px; color: #666; margin-top: 5px;">Foto saat ini (upload foto baru untuk menggantinya)</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small style="color: #666;">Format: JPG, JPEG, PNG, GIF (Max 2MB)</small>
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="tersedia" <?php echo ($edit_data && $edit_data['status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                        <option value="maintenance" <?php echo ($edit_data && $edit_data['status'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                    </select>
                </div>
                
                <button type="submit" name="<?php echo $edit_data ? 'update' : 'tambah'; ?>" class="btn btn-primary">
                    <?php echo $edit_data ? 'Update Lapangan' : 'Tambah Lapangan'; ?>
                </button>
                
                <?php if ($edit_data): ?>
                    <a href="kelola_lapangan.php" class="btn btn-danger">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Daftar Lapangan -->
        <div class="card">
            <div class="card-header">📋 Daftar Lapangan</div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis Olahraga</th>
                        <th>Harga/Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($lapangan)): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <?php if ($row['foto'] && file_exists('../uploads/lapangan/' . $row['foto'])): ?>
                                <img src="../uploads/lapangan/<?php echo $row['foto']; ?>" 
                                     style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;">
                            <?php else: ?>
                                <div style="width: 80px; height: 60px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 5px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                                    <?php 
                                    $emoji = ['Futsal' => '⚽', 'Basket' => '🏀', 'Badminton' => '🏸', 'Voli' => '🏐', 'Tenis' => '🎾'];
                                    echo isset($emoji[$row['jenis_olahraga']]) ? $emoji[$row['jenis_olahraga']] : '🏅';
                                    ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['nama_lapangan']; ?></td>
                        <td><?php echo $row['jenis_olahraga']; ?></td>
                        <td><?php echo format_rupiah($row['harga_per_jam']); ?></td>
                        <td>
                            <span class="badge <?php echo $row['status'] == 'tersedia' ? 'badge-success' : 'badge-warning'; ?>">
                                <?php echo strtoupper($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Edit</a>
                            <a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" 
                               onclick="return confirm('Yakin ingin menghapus lapangan ini?')">Hapus</a>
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
            margin-right: 5px;
        }
    </style>
</body>
</html>