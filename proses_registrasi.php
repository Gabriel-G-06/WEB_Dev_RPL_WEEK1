<?php
/**
 * GPIB Penabur - Church Member Registration Processing
 * Handles family and member data insertion with photo upload
 */

// Start session for error handling
session_start();

// Include database connection
require_once 'koneksi.php';

// Security: Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registrasi.php");
    exit();
}

// Initialize response
$success = false;
$error_message = "";

try {
    // Start transaction for data integrity
    mysqli_begin_transaction($conn);
    
    // ==========================================
    // STEP 1: Sanitize and Validate Family Data
    // ==========================================
    
    $nama_keluarga = trim($_POST['nama_keluarga'] ?? '');
    $sektor = intval($_POST['sektor'] ?? 0);
    $wa_utama = trim($_POST['wa_utama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    
    // Validation
    if (empty($nama_keluarga) || empty($alamat)) {
        throw new Exception("Nama kepala keluarga dan alamat wajib diisi.");
    }
    
    if ($sektor < 1 || $sektor > 4) {
        throw new Exception("Sektor pelayanan tidak valid (harus 1-4).");
    }
    
    if (!preg_match('/^[0-9]{10,13}$/', $wa_utama)) {
        throw new Exception("Nomor WhatsApp tidak valid.");
    }
    
    // Escape strings for SQL safety
    $nama_keluarga = mysqli_real_escape_string($conn, $nama_keluarga);
    $wa_utama = mysqli_real_escape_string($conn, $wa_utama);
    $alamat = mysqli_real_escape_string($conn, $alamat);
    
    // ==========================================
    // STEP 2: Insert Family Data
    // ==========================================
    
    $sql_keluarga = "INSERT INTO keluarga (nama_keluarga, sektor_pelayanan, no_wa_utama, alamat) 
                     VALUES ('$nama_keluarga', $sektor, '$wa_utama', '$alamat')";
    
    if (!mysqli_query($conn, $sql_keluarga)) {
        throw new Exception("Gagal menyimpan data keluarga: " . mysqli_error($conn));
    }
    
    // Get the inserted family ID
    $id_keluarga = mysqli_insert_id($conn);
    
    if ($id_keluarga <= 0) {
        throw new Exception("Gagal mendapatkan ID keluarga.");
    }
    
    // ==========================================
    // STEP 3: Setup Upload Directory
    // ==========================================
    
    $upload_dir = __DIR__ . "/uploads/foto_jemaat/";
    
    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            throw new Exception("Gagal membuat folder upload.");
        }
    }
    
    // ==========================================
    // STEP 4: Process Family Members
    // ==========================================
    
    if (!isset($_POST['member_nama']) || !is_array($_POST['member_nama'])) {
        throw new Exception("Data anggota keluarga tidak valid.");
    }
    
    $member_names = $_POST['member_nama'];
    $member_relations = $_POST['member_hub'] ?? [];
    $member_places = $_POST['member_tempat'] ?? [];
    $member_dates = $_POST['member_tgl'] ?? [];
    $member_emails = $_POST['member_email'] ?? [];
    
    $total_members = count($member_names);
    $inserted_members = 0;
    
    // Process each member
    for ($i = 0; $i < $total_members; $i++) {
        // Get member data
        $nama = trim($member_names[$i] ?? '');
        $hubungan = trim($member_relations[$i] ?? 'Lainnya');
        $tempat = trim($member_places[$i] ?? '');
        $tgl = trim($member_dates[$i] ?? '');
        $email = trim($member_emails[$i] ?? '');
        
        // Skip if name is empty
        if (empty($nama)) {
            continue;
        }
        
        // Escape for SQL
        $nama = mysqli_real_escape_string($conn, $nama);
        $hubungan = mysqli_real_escape_string($conn, $hubungan);
        $tempat = mysqli_real_escape_string($conn, $tempat);
        $email = mysqli_real_escape_string($conn, $email);
        
        // Validate and format date
        $tgl_formatted = 'NULL';
        if (!empty($tgl) && strtotime($tgl)) {
            $tgl_formatted = "'" . mysqli_real_escape_string($conn, $tgl) . "'";
        }
        
        // Default photo
        $foto_name = 'default.jpg';
        
        // ==========================================
        // STEP 5: Handle Photo Upload (if exists)
        // ==========================================
        
        if (isset($_FILES['foto_member']['name'][$i]) && 
            $_FILES['foto_member']['error'][$i] === UPLOAD_ERR_OK) {
            
            $tmp_name = $_FILES['foto_member']['tmp_name'][$i];
            $file_size = $_FILES['foto_member']['size'][$i];
            
            // Validate file size (2MB max)
            if ($file_size > 2097152) {
                // Skip photo but continue with member registration
                error_log("Photo too large for member: $nama");
            } else {
                // Get image info
                $img_info = @getimagesize($tmp_name);
                
                if ($img_info !== false) {
                    $source = null;
                    
                    // Create image resource based on MIME type
                    switch ($img_info['mime']) {
                        case 'image/jpeg':
                            $source = @imagecreatefromjpeg($tmp_name);
                            break;
                        case 'image/png':
                            $source = @imagecreatefrompng($tmp_name);
                            break;
                        case 'image/gif':
                            $source = @imagecreatefromgif($tmp_name);
                            break;
                    }
                    
                    // Compress and save image
                    if ($source !== null && $source !== false) {
                        $foto_name = "IMG_" . $id_keluarga . "_" . ($i + 1) . "_" . uniqid() . ".jpg";
                        $target_path = $upload_dir . $foto_name;
                        
                        // Save with 70% quality (good balance)
                        if (imagejpeg($source, $target_path, 70)) {
                            // Set proper permissions
                            chmod($target_path, 0644);
                        } else {
                            $foto_name = 'default.jpg';
                            error_log("Failed to save photo for member: $nama");
                        }
                        
                        imagedestroy($source);
                    }
                }
            }
        }
        
        $foto_name = mysqli_real_escape_string($conn, $foto_name);
        
        // ==========================================
        // STEP 6: Insert Member Data
        // ==========================================
        
        $sql_member = "INSERT INTO anggota_jemaat 
                       (id_keluarga, nama_lengkap, hubungan_keluarga, tempat_lahir, tgl_lahir, email, foto_path) 
                       VALUES 
                       ($id_keluarga, '$nama', '$hubungan', '$tempat', $tgl_formatted, '$email', '$foto_name')";
        
        if (mysqli_query($conn, $sql_member)) {
            $inserted_members++;
        } else {
            error_log("Failed to insert member: $nama - " . mysqli_error($conn));
        }
    }
    
    // ==========================================
    // STEP 7: Validation Check
    // ==========================================
    
    if ($inserted_members === 0) {
        throw new Exception("Tidak ada anggota keluarga yang berhasil disimpan.");
    }
    
    // ==========================================
    // STEP 8: Commit Transaction
    // ==========================================
    
    mysqli_commit($conn);
    $success = true;
    
    // Log success
    error_log("Registration successful - Family ID: $id_keluarga, Members: $inserted_members");
    
} catch (Exception $e) {
    // Rollback on any error
    mysqli_rollback($conn);
    $error_message = $e->getMessage();
    error_log("Registration error: " . $error_message);
}

// Close database connection
mysqli_close($conn);

// ==========================================
// STEP 9: Response to User
// ==========================================

if ($success) {
    // Success response
    echo "<script>
        alert('✅ Pendaftaran Berhasil!\\n\\nData keluarga dan $inserted_members anggota telah tersimpan.\\nTerima kasih atas partisipasi Anda.');
        window.location.href = 'index.php';
    </script>";
} else {
    // Error response
    echo "<script>
        alert('❌ Pendaftaran Gagal!\\n\\n$error_message\\n\\nSilakan coba lagi atau hubungi admin.');
        history.back();
    </script>";
}

// Alternative: Redirect to success/error page
// if ($success) {
//     header("Location: success.php?members=$inserted_members");
// } else {
//     header("Location: error.php?msg=" . urlencode($error_message));
// }
exit();
?>