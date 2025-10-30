<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_booking_lapangan');

// Koneksi ke database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Fungsi untuk membersihkan input
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Fungsi untuk cek login
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
}

// Fungsi untuk cek role admin
function check_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location: ../index.php");
        exit();
    }
}

// Fungsi untuk format rupiah
function format_rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk cek ketersediaan lapangan
function cek_ketersediaan($lapangan_id, $tanggal, $jam_mulai, $jam_selesai, $booking_id = null) {
    global $conn;
    
    $query = "SELECT * FROM booking 
              WHERE lapangan_id = '$lapangan_id' 
              AND tanggal_booking = '$tanggal'
              AND status_booking IN ('pending', 'approved')
              AND (
                  (jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')
              )";
    
    if ($booking_id) {
        $query .= " AND id != '$booking_id'";
    }
    
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result) == 0;
}
?>