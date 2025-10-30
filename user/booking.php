<?php
session_start();
require_once '../config/database.php';

check_login();

$success = '';
$error = '';

// Ambil ID lapangan
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$lapangan_id = clean_input($_GET['id']);

// Ambil data lapangan
$query_lapangan = mysqli_query($conn, "SELECT * FROM lapangan WHERE id = '$lapangan_id'");
if (mysqli_num_rows($query_lapangan) == 0) {
    header("Location: index.php");
    exit();
}
$lapangan = mysqli_fetch_assoc($query_lapangan);

// Proses booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal_booking = clean_input($_POST['tanggal_booking']);
    $jam_mulai = clean_input($_POST['jam_mulai']);
    $jam_selesai = clean_input($_POST['jam_selesai']);
    $catatan = clean_input($_POST['catatan']);
    
    // Validasi tanggal tidak boleh kurang dari hari ini
    if ($tanggal_booking < date('Y-m-d')) {
        $error = "Tanggal booking tidak boleh kurang dari hari ini!";
    } 
    // Validasi jam selesai harus lebih besar dari jam mulai
    elseif ($jam_selesai <= $jam_mulai) {
        $error = "Jam selesai harus lebih besar dari jam mulai!";
    }
    // Cek ketersediaan
    elseif (!cek_ketersediaan($lapangan_id, $tanggal_booking, $jam_mulai, $jam_selesai)) {
        $error = "Maaf, lapangan sudah dibooking pada jam tersebut!";
    } else {
        // Hitung total jam
        $mulai = strtotime($jam_mulai);
        $selesai = strtotime($jam_selesai);
        $total_jam = ($selesai - $mulai) / 3600;
        
        // Hitung total harga
        $total_harga = $total_jam * $lapangan['harga_per_jam'];
        
        // Insert booking
        $user_id = $_SESSION['user_id'];
        $query = "INSERT INTO booking (user_id, lapangan_id, tanggal_booking, jam_mulai, jam_selesai, total_harga, catatan, status_booking) 
                  VALUES ('$user_id', '$lapangan_id', '$tanggal_booking', '$jam_mulai', '$jam_selesai', '$total_harga', '$catatan', 'pending')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Booking berhasil! Silakan tunggu konfirmasi admin.";
        } else {
            $error = "Booking gagal: " . mysqli_error($conn);
        }
    }
}

// Ambil booking yang ada untuk lapangan ini
$query_existing = "SELECT * FROM booking 
                   WHERE lapangan_id = '$lapangan_id' 
                   AND tanggal_booking >= CURDATE() 
                   AND status_booking IN ('pending', 'approved')
                   ORDER BY tanggal_booking, jam_mulai";
$existing_bookings = mysqli_query($conn, $query_existing);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Lapangan - <?php echo $lapangan['nama_lapangan']; ?></title>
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
        <a href="index.php" class="btn btn-info" style="margin-bottom: 20px;">← Kembali</a>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Form Booking -->
            <div class="card">
                <div class="card-header">📝 Form Booking</div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <?php if ($lapangan['foto'] && file_exists('../uploads/lapangan/' . $lapangan['foto'])): ?>
                        <img src="../uploads/lapangan/<?php echo $lapangan['foto']; ?>" 
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                    <?php endif; ?>
                    <h3 style="margin-bottom: 10px; color: #333;"><?php echo $lapangan['nama_lapangan']; ?></h3>
                    <p style="color: #666; margin-bottom: 5px;">📍 <?php echo $lapangan['jenis_olahraga']; ?></p>
                    <p style="color: #666; margin-bottom: 5px;">💰 <?php echo format_rupiah($lapangan['harga_per_jam']); ?>/jam</p>
                    <p style="color: #666; margin-bottom: 0;">📝 <?php echo $lapangan['deskripsi']; ?></p>
                </div>
                
                <form method="POST" action="" id="bookingForm">
                    <div class="form-group">
                        <label>Tanggal Booking</label>
                        <input type="date" name="tanggal_booking" class="form-control" 
                               min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" 
                                  placeholder="Catatan tambahan untuk booking Anda"></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Estimasi Harga:</strong><br>
                        <span id="estimasi">Pilih jam untuk melihat estimasi</span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Booking Sekarang
                    </button>
                </form>
            </div>

            <!-- Jadwal Booking -->
            <div class="card">
                <div class="card-header">📅 Jadwal Booking yang Ada</div>
                
                <?php if (mysqli_num_rows($existing_bookings) > 0): ?>
                    <div style="max-height: 500px; overflow-y: auto;">
                        <?php while ($booking = mysqli_fetch_assoc($existing_bookings)): ?>
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px; border-left: 4px solid #e74c3c;">
                                <div style="font-weight: bold; color: #333; margin-bottom: 5px;">
                                    📅 <?php echo date('d/m/Y', strtotime($booking['tanggal_booking'])); ?>
                                </div>
                                <div style="color: #666;">
                                    🕐 <?php echo substr($booking['jam_mulai'], 0, 5) . ' - ' . substr($booking['jam_selesai'], 0, 5); ?>
                                </div>
                                <div style="margin-top: 8px;">
                                    <span class="badge badge-booked">BOOKED</span>
                                    <span class="badge <?php echo $booking['status_booking'] == 'pending' ? 'badge-warning' : 'badge-success'; ?>">
                                        <?php echo strtoupper($booking['status_booking']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 30px; color: #999;">
                        Belum ada booking untuk lapangan ini
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Hitung estimasi harga
        document.addEventListener('DOMContentLoaded', function() {
            const jamMulai = document.querySelector('input[name="jam_mulai"]');
            const jamSelesai = document.querySelector('input[name="jam_selesai"]');
            const hargaPerJam = <?php echo $lapangan['harga_per_jam']; ?>;
            
            function hitungEstimasi() {
                if (jamMulai.value && jamSelesai.value) {
                    const mulai = new Date('2000-01-01 ' + jamMulai.value);
                    const selesai = new Date('2000-01-01 ' + jamSelesai.value);
                    const diffMs = selesai - mulai;
                    const diffHrs = diffMs / (1000 * 60 * 60);
                    
                    if (diffHrs > 0) {
                        const total = diffHrs * hargaPerJam;
                        document.getElementById('estimasi').innerHTML = 
                            diffHrs + ' jam × Rp ' + hargaPerJam.toLocaleString('id-ID') + 
                            ' = <strong>Rp ' + total.toLocaleString('id-ID') + '</strong>';
                    } else {
                        document.getElementById('estimasi').innerHTML = 'Jam selesai harus lebih besar dari jam mulai';
                    }
                }
            }
            
            jamMulai.addEventListener('change', hitungEstimasi);
            jamSelesai.addEventListener('change', hitungEstimasi);
        });
    </script>

    <style>
        @media (max-width: 768px) {
            div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</body>
</html>m