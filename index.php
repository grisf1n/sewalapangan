<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: user/index.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Lapangan Olahraga</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div style="min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 20px;">
        <div style="background: white; padding: 60px 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); max-width: 600px;">
            <div style="font-size: 80px; margin-bottom: 20px;">⚽🏀🏸</div>
            <h1 style="font-size: 42px; color: #333; margin-bottom: 15px;">
                Booking Lapangan Olahraga
            </h1>
            <p style="font-size: 18px; color: #666; margin-bottom: 40px; line-height: 1.6;">
                Sistem booking lapangan olahraga yang mudah dan cepat. <br>
                Booking lapangan favorit Anda sekarang juga!
            </p>
            
            <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <a href="auth/login.php" class="btn btn-primary" style="font-size: 18px; padding: 15px 40px;">
                    🔐 Login
                </a>
                <a href="auth/register.php" class="btn btn-success" style="font-size: 18px; padding: 15px 40px;">
                    📝 Daftar
                </a>
            </div>
            
            <div style="margin-top: 40px; padding-top: 30px; border-top: 2px solid #eee;">
                <h3 style="color: #333; margin-bottom: 20px;">Fitur Unggulan</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; text-align: left;">
                    <div>
                        <div style="font-size: 32px; margin-bottom: 8px;">✓</div>
                        <div style="font-weight: bold; color: #333;">Booking Real-time</div>
                        <div style="font-size: 14px; color: #666;">Status booking langsung terupdate</div>
                    </div>
                    <div>
                        <div style="font-size: 32px; margin-bottom: 8px;">💰</div>
                        <div style="font-weight: bold; color: #333;">Harga Transparan</div>
                        <div style="font-size: 14px; color: #666;">Kalkulasi harga otomatis</div>
                    </div>
                    <div>
                        <div style="font-size: 32px; margin-bottom: 8px;">📅</div>
                        <div style="font-weight: bold; color: #333;">Jadwal Jelas</div>
                        <div style="font-size: 14px; color: #666;">Lihat jadwal yang tersedia</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px; color: white; opacity: 0.9;">
            <p>© 2024 Booking Lapangan Olahraga. Dibuat dengan ❤️</p>
        </div>
    </div>
</body>
</html>