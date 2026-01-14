<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Warga Jemaat | GPIB Penabur Surakarta</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --gold: #C5A059;
            --dark: #2C2C2C;
            --white: #FFFFFF;
        }

        body {
            background: linear-gradient(135deg, #F8F9FA 0%, #FFFFFF 100%);
            font-family: 'Roboto', sans-serif;
            color: var(--dark);
        }

        /* Navbar Majestic */
        .navbar-majestic {
            background: linear-gradient(to bottom, rgba(255,255,255,0.98), rgba(255,255,255,0.95)) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(197, 160, 89, 0.15);
            padding: 1rem 0;
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark) !important;
        }

        .brand-highlight {
            color: var(--gold);
        }

        .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            padding: 0.5rem 1.2rem !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--gold) !important;
        }

        /* Header */
        .majestic-header {
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)), url('asset/img/hero-1.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 140px 0 90px 0;
            border-bottom: 5px solid var(--gold);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        .majestic-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .majestic-header p {
            color: var(--gold);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Form Card */
        .reg-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
            padding: 50px;
            margin-top: -60px;
            margin-bottom: 60px;
            border: 2px solid rgba(197, 160, 89, 0.2);
            position: relative;
            z-index: 2;
        }

        .form-section-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark);
            border-bottom: 3px solid var(--gold);
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 1.8rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .required::after {
            content: " *";
            color: #dc3545;
            font-weight: 700;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 0.2rem rgba(197, 160, 89, 0.25);
        }

        .member-entry {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            position: relative;
            transition: all 0.3s ease;
        }

        .member-entry:hover {
            border-color: var(--gold);
            box-shadow: 0 5px 20px rgba(197, 160, 89, 0.2);
        }

        .remove-member {
            position: absolute;
            top: -15px;
            right: -15px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            border: 3px solid white;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .remove-member:hover {
            background: #c82333;
            transform: scale(1.1);
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold) 0%, #B8935A 100%);
            color: white;
            border: none;
            padding: 15px 50px;
            font-weight: 700;
            border-radius: 50px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.4s ease;
            box-shadow: 0 6px 20px rgba(197, 160, 89, 0.3);
        }

        .btn-gold:hover {
            background: linear-gradient(135deg, var(--dark) 0%, #1a1a1a 100%);
            color: var(--gold);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(197, 160, 89, 0.5);
        }

        .btn-add-member {
            background: var(--dark);
            color: var(--gold);
            border: 2px solid var(--gold);
            padding: 8px 20px;
            font-size: 0.9rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-add-member:hover {
            background: var(--gold);
            color: white;
            border-color: var(--gold);
        }

        .btn-back {
            background: transparent;
            border: 2px solid var(--gold);
            color: var(--gold);
            padding: 10px 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background: var(--gold);
            color: white;
            text-decoration: none;
            transform: translateX(-5px);
        }

        /* Footer */
        .footer-majestic {
            background: linear-gradient(135deg, var(--dark) 0%, #1a1a1a 100%);
            color: white;
            padding: 3rem 0 1.5rem;
        }

        .copyright {
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(197, 160, 89, 0.2);
        }

        @media (max-width: 768px) {
            .majestic-header h1 {
                font-size: 2rem;
            }

            .reg-card {
                padding: 30px 20px;
            }

            .form-section-title {
                font-size: 1.4rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-majestic fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                GPIB <span class="brand-highlight">Penabur</span>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#ibadah">Jadwal Ibadah</a></li>
                    <li class="nav-item"><a class="nav-link" href="warta.php">Warta Jemaat</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#pelayanan">Pelayanan</a></li>
                    <li class="nav-item"><a class="nav-link active" href="registrasi.php">Registrasi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="majestic-header text-center">
        <div class="container" data-aos="zoom-in" data-aos-duration="1200">
            <img src="asset/img/2024 GPIB Penabur - Rata.png" height="90" alt="Logo" class="mb-3">
            <h1>Pendaftaran Warga Jemaat</h1>
            <p>Kemuliaan Bagi Allah di Tempat Yang Maha Tinggi</p>
        </div>
    </div>

    <!-- Form Section -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="reg-card" data-aos="fade-up" data-aos-delay="200">
                    
                    <a href="index.html" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>

                    <form action="proses_registrasi.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <!-- Data Utama Keluarga -->
                        <div data-aos="fade-right">
                            <h4 class="form-section-title">
                                <span><i class="fas fa-church mr-2"></i> Data Utama Keluarga</span>
                            </h4>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="required">Nama Kepala Keluarga</label>
                                    <input type="text" name="nama_keluarga" class="form-control" placeholder="Sesuai Kartu Keluarga" required>
                                    <div class="invalid-feedback">Mohon isi nama kepala keluarga</div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="required">Sektor Pelayanan</label>
                                    <select name="sektor" class="form-control" required>
                                        <option value="">Pilih Sektor...</option>
                                        <option value="1">Sektor 1</option>
                                        <option value="2">Sektor 2</option>
                                        <option value="3">Sektor 3</option>
                                        <option value="4">Sektor 4</option>
                                    </select>
                                    <div class="invalid-feedback">Mohon pilih sektor</div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="required">WhatsApp Utama</label>
                                    <input type="tel" name="wa_utama" class="form-control" placeholder="0812..." pattern="[0-9]{10,13}" required>
                                    <div class="invalid-feedback">Nomor WA tidak valid</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <label class="required">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Jl. ..." required></textarea>
                                    <div class="invalid-feedback">Mohon isi alamat lengkap</div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Anggota Keluarga -->
                        <div class="mt-5" data-aos="fade-left">
                            <h4 class="form-section-title">
                                <span><i class="fas fa-users mr-2"></i> Detail Anggota Keluarga</span>
                                <button type="button" class="btn btn-add-member" id="addMemberBtn">
                                    <i class="fas fa-plus mr-1"></i> Tambah Anggota
                                </button>
                            </h4>
                            
                            <div id="membersWrapper">
                                <!-- Anggota Pertama (Kepala Keluarga) -->
                                <div class="member-entry" data-aos="fade-up">
                                    <div class="row">
                                        <div class="col-md-4 form-group">
                                            <label class="required">Nama Lengkap</label>
                                            <input type="text" name="member_nama[]" class="form-control" required>
                                        </div>
                                        <div class="col-md-2 form-group">
                                            <label class="required">Hubungan</label>
                                            <select name="member_hub[]" class="form-control" required>
                                                <option value="Kepala Keluarga">Kepala Keluarga</option>
                                                <option value="Istri">Istri</option>
                                                <option value="Anak">Anak</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label class="required">Tempat Lahir</label>
                                            <input type="text" name="member_tempat[]" class="form-control" placeholder="Kota" required>
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label class="required">Tanggal Lahir</label>
                                            <input type="date" name="member_tgl[]" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Email</label>
                                            <input type="email" name="member_email[]" class="form-control" placeholder="email@example.com">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Foto Profil (Opsional)</label>
                                            <input type="file" name="foto_member[]" class="form-control-file" accept="image/*">
                                            <small class="form-text text-muted">Max 2MB, format JPG/PNG</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-gold btn-lg shadow">
                                <i class="fas fa-paper-plane mr-2"></i> KIRIM PENDAFTARAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-majestic">
        <div class="container">
            <div class="copyright">
                &copy; 2026 GPIB Penabur Surakarta. All Rights Reserved. | Glory to God Alone
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: false
        });

        $(document).ready(function() {
            // Add Member Button
            let memberCount = 1;
            $('#addMemberBtn').on('click', function() {
                memberCount++;
                const html = `
                <div class="member-entry" data-aos="fade-up">
                    <button type="button" class="remove-member">&times;</button>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="required">Nama Lengkap</label>
                            <input type="text" name="member_nama[]" class="form-control" required>
                        </div>
                        <div class="col-md-2 form-group">
                            <label class="required">Hubungan</label>
                            <select name="member_hub[]" class="form-control" required>
                                <option value="Istri">Istri</option>
                                <option value="Anak" selected>Anak</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="required">Tempat Lahir</label>
                            <input type="text" name="member_tempat[]" class="form-control" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="required">Tanggal Lahir</label>
                            <input type="date" name="member_tgl[]" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" name="member_email[]" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Foto Profil (Opsional)</label>
                            <input type="file" name="foto_member[]" class="form-control-file" accept="image/*">
                            <small class="form-text text-muted">Max 2MB, format JPG/PNG</small>
                        </div>
                    </div>
                </div>`;
                
                $('#membersWrapper').append(html);
                AOS.refresh();
            });

            // Remove Member
            $(document).on('click', '.remove-member', function() {
                $(this).closest('.member-entry').fadeOut(300, function() {
                    $(this).remove();
                });
            });

            // Form Validation
            $('form.needs-validation').on('submit', function(e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                $(this).addClass('was-validated');
            });

            // File size validation
            $(document).on('change', 'input[type="file"]', function() {
                const file = this.files[0];
                if (file && file.size > 2097152) { // 2MB
                    alert('Ukuran file terlalu besar! Maksimal 2MB');
                    $(this).val('');
                }
            });
        });
    </script>
</body>
</html>