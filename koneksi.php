<?php
/**
 * Database Connection File
 * GPIB Penabur Surakarta
 * 
 * Konfigurasi koneksi database MySQL
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');      // Host database (biasanya localhost)
define('DB_USER', 'root');           // Username database
define('DB_PASS', '');               // Password database (kosongkan jika tidak ada)
define('DB_NAME', 'gpib_penabur');   // Nama database

// Membuat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8 untuk support karakter Indonesia
mysqli_set_charset($conn, "utf8");

// Zona waktu Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

/**
 * Fungsi helper untuk query aman (mencegah SQL Injection)
 */
function escape_string($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

/**
 * Fungsi untuk menutup koneksi (opsional, dipanggil di akhir script)
 */
function close_connection() {
    global $conn;
    if ($conn) {
        mysqli_close($conn);
    }
}
?>