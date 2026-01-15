<?php
/**
 * Real-Time Statistics API
 * Returns total families and sectors for dashboard
 */

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

// Prevent caching for real-time data
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');

// CORS headers (if needed for external access)
// header('Access-Control-Allow-Origin: *');

// Include database connection
require_once 'koneksi.php';

// Initialize response
$response = [
    'success' => false,
    'total_kk' => 0,
    'total_sectors' => 0,
    'error' => null,
    'timestamp' => date('Y-m-d H:i:s')
];

try {
    // ==========================================
    // Query 1: Total Active Families
    // ==========================================
    
    $sql_kk = "SELECT COUNT(*) as total 
               FROM keluarga 
               WHERE status_aktif = 'aktif'";
    
    $result_kk = mysqli_query($conn, $sql_kk);
    
    if (!$result_kk) {
        throw new Exception("Query error: " . mysqli_error($conn));
    }
    
    $row_kk = mysqli_fetch_assoc($result_kk);
    $total_kk = intval($row_kk['total'] ?? 0);
    
    mysqli_free_result($result_kk);
    
    // ==========================================
    // Query 2: Total Unique Sectors
    // ==========================================
    
    $sql_sectors = "SELECT COUNT(DISTINCT sektor_pelayanan) as total 
                    FROM keluarga 
                    WHERE status_aktif = 'aktif'";
    
    $result_sectors = mysqli_query($conn, $sql_sectors);
    
    if (!$result_sectors) {
        throw new Exception("Query error: " . mysqli_error($conn));
    }
    
    $row_sectors = mysqli_fetch_assoc($result_sectors);
    $total_sectors = intval($row_sectors['total'] ?? 0);
    
    mysqli_free_result($result_sectors);
    
    // ==========================================
    // Optional: Additional Statistics
    // ==========================================
    
    // Total members
    $sql_members = "SELECT COUNT(*) as total FROM anggota_jemaat";
    $result_members = mysqli_query($conn, $sql_members);
    $row_members = mysqli_fetch_assoc($result_members);
    $total_members = intval($row_members['total'] ?? 0);
    mysqli_free_result($result_members);
    
    // ==========================================
    // Build Success Response
    // ==========================================
    
    $response['success'] = true;
    $response['total_kk'] = $total_kk;
    $response['total_sectors'] = $total_sectors;
    $response['total_members'] = $total_members; // Bonus stat
    
    // Additional metadata
    $response['metadata'] = [
        'last_updated' => date('Y-m-d H:i:s'),
        'data_source' => 'MySQL Database',
        'cache_duration' => 30 // seconds
    ];
    
} catch (Exception $e) {
    // Handle errors gracefully
    $response['success'] = false;
    $response['error'] = $e->getMessage();
    
    // Log error for debugging
    error_log("Stats API Error: " . $e->getMessage());
    
    // Return error with 500 status code
    http_response_code(500);
}

// Close database connection
mysqli_close($conn);

// Return JSON response
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
exit();
?>