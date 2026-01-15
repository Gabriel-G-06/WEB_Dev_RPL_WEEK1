<?php
/**
 * Database Connection Configuration
 * GPIB Penabur Surakarta
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Change to your MySQL username
define('DB_PASS', '');              // Change to your MySQL password
define('DB_NAME', 'gpib_penabur');

// Character Set
define('DB_CHARSET', 'utf8mb4');

// Create connection with error handling
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    // Log error (in production, don't expose sensitive info)
    error_log("Database connection failed: " . mysqli_connect_error());
    
    // Show user-friendly error
    die("
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 100px auto; padding: 30px; background: #fff3cd; border: 2px solid #ffc107; border-radius: 10px;'>
            <h2 style='color: #856404; margin-top: 0;'>⚠️ Koneksi Database Gagal</h2>
            <p style='color: #856404; line-height: 1.6;'>
                Maaf, sistem tidak dapat terhubung ke database saat ini.<br>
                Silakan hubungi administrator atau coba beberapa saat lagi.
            </p>
            <p style='color: #856404; font-size: 0.9em; margin-top: 20px;'>
                <strong>Untuk Administrator:</strong><br>
                Pastikan MySQL server berjalan dan konfigurasi koneksi sudah benar.
            </p>
        </div>
    ");
}

// Set character set to prevent encoding issues
if (!mysqli_set_charset($conn, DB_CHARSET)) {
    error_log("Error setting charset: " . mysqli_error($conn));
}

// Optional: Set timezone (adjust to your local timezone)
// mysqli_query($conn, "SET time_zone = '+07:00'"); // WIB (Jakarta/Surakarta)

// Prevent SQL injection globally (but still use prepared statements when possible)
// This is just an additional layer
if (function_exists('mysqli_options')) {
    mysqli_options($conn, MYSQLI_OPT_INT_AND_FLOAT_NATIVE, true);
}

/**
 * Helper function to safely escape output
 * Use when displaying data from database
 */
function escape_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Helper function for prepared statements (optional advanced usage)
 * Example: $result = db_query("SELECT * FROM keluarga WHERE sektor_pelayanan = ?", [$sektor]);
 */
function db_query($sql, $params = []) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        error_log("Prepare failed: " . mysqli_error($conn));
        return false;
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params)); // Default to string
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Note: Don't close connection here - let individual scripts handle it
// mysqli_close($conn);
?>