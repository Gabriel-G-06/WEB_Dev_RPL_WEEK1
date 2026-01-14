<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape input untuk keamanan
    $nama_keluarga = mysqli_real_escape_string($conn, $_POST['nama_keluarga']);
    $sektor = mysqli_real_escape_string($conn, $_POST['sektor']);
    $wa_utama = mysqli_real_escape_string($conn, $_POST['wa_utama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    // Insert Data Keluarga
    $sql_keluarga = "INSERT INTO keluarga (nama_keluarga, sektor_pelayanan, no_wa_utama, alamat) 
                     VALUES ('$nama_keluarga', '$sektor', '$wa_utama', '$alamat')";
    
    if (mysqli_query($conn, $sql_keluarga)) {
        $id_keluarga = mysqli_insert_id($conn);
        $upload_dir = "uploads/foto_jemaat/";
        
        // Buat folder jika belum ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Loop Anggota Keluarga
        if (isset($_POST['member_nama']) && is_array($_POST['member_nama'])) {
            foreach ($_POST['member_nama'] as $key => $nama) {
                $nama = mysqli_real_escape_string($conn, $nama);
                $hub = mysqli_real_escape_string($conn, $_POST['member_hub'][$key]);
                $tempat = isset($_POST['member_tempat'][$key]) ? mysqli_real_escape_string($conn, $_POST['member_tempat'][$key]) : '';
                $tgl = isset($_POST['member_tgl'][$key]) ? mysqli_real_escape_string($conn, $_POST['member_tgl'][$key]) : NULL;
                $email = isset($_POST['member_email'][$key]) ? mysqli_real_escape_string($conn, $_POST['member_email'][$key]) : '';
                $foto_name = "default.jpg";

                // Proses Foto (jika ada)
                if (isset($_FILES['foto_member']['name'][$key]) && $_FILES['foto_member']['error'][$key] == 0) {
                    $tmp_name = $_FILES['foto_member']['tmp_name'][$key];
                    $foto_name = "IMG_" . uniqid() . ".jpg";
                    
                    // Kompresi Gambar
                    $img_info = @getimagesize($tmp_name);
                    if ($img_info !== false) {
                        $source = null;
                        
                        if ($img_info['mime'] == 'image/jpeg') {
                            $source = imagecreatefromjpeg($tmp_name);
                        } elseif ($img_info['mime'] == 'image/png') {
                            $source = imagecreatefrompng($tmp_name);
                        }
                        
                        if ($source) {
                            imagejpeg($source, $upload_dir . $foto_name, 60);
                            imagedestroy($source);
                        }
                    }
                }

                // Insert Anggota
                $sql_member = "INSERT INTO anggota_jemaat (id_keluarga, nama_lengkap, hubungan_keluarga, tempat_lahir, tgl_lahir, email, foto_path) 
                               VALUES ('$id_keluarga', '$nama', '$hub', '$tempat', " . ($tgl ? "'$tgl'" : "NULL") . ", '$email', '$foto_name')";
                mysqli_query($conn, $sql_member);
            }
        }
        
        echo "<script>alert('Pendaftaran Berhasil Disimpan!'); window.location='index.html';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($conn) . "'); history.back();</script>";
    }
}
?>