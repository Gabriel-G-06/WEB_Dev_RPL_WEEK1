<?php
/**
 * get_stats.php
 * API Endpoint untuk mengambil statistik jemaat real-time
 * GPIB Penabur Surakarta
 */

// Set header JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Include koneksi database
require_once "koneksi.php";

// Inisialisasi response
$response = array(
    'total_kk' => 0,
    'total_sectors' => 0,
    'total_anggota' => 0,
    'success' => false,
    'timestamp' => date('Y-m-d H:i:s')
);

try {
    // Menggunakan View untuk performa lebih baik
    $sql = "SELECT 
                total_keluarga AS total_kk,
                total_sektor AS total_sectors,
                total_anggota
            FROM v_statistik_jemaat";
    
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        $response['total_kk'] = (int)$row['total_kk'];
        $response['total_sectors'] = (int)$row['total_sectors'];
        $response['total_anggota'] = (int)$row['total_anggota'];
        $response['success'] = true;
        
        // Tambahan: Data per sektor (opsional)
        $sql_sektor = "SELECT 
                        sektor_pelayanan,
                        COUNT(*) as jumlah
                      FROM keluarga 
                      GROUP BY sektor_pelayanan 
                      ORDER BY sektor_pelayanan";
        
        $result_sektor = mysqli_query($conn, $sql_sektor);
        
        if ($result_sektor) {
            $response['per_sektor'] = array();
            while ($row_sektor = mysqli_fetch_assoc($result_sektor)) {
                $response['per_sektor'][] = array(
                    'sektor' => $row_sektor['sektor_pelayanan'],
                    'jumlah' => (int)$row_sektor['jumlah']
                );
            }
        }
        
    } else {
        $response['error'] = 'Data tidak ditemukan';
    }
    
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
    $response['success'] = false;
}

// Output JSON
echo json_encode($response, JSON_PRETTY_PRINT);

// Tutup koneksi
mysqli_close($conn);
?>