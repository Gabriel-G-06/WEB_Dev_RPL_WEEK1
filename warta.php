/* <?php
include "koneksi.php";

// Fetch warta dari database (jika ada)
$sql_warta = "SELECT * FROM warta ORDER BY tanggal_warta DESC LIMIT 10";
$result_warta = mysqli_query($conn, $sql_warta);
?> */
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warta Jemaat | GPIB Penabur Surakarta</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --gold: #C5A059;
            --dark: #2C2C2C;
            --soft-gold: #f1e6cc;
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

        .nav-link:hover {
            color: var(--gold) !important;
        }

        /* Header Section */
        .warta-header {
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)), url('asset/img/hero-1.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 140px 0 100px 0;
            color: white;
            border-bottom: 5px solid var(--gold);
            position: relative;
            overflow: hidden;
        }

        .warta-header::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, transparent 0%, var(--gold) 50%, transparent 100%);
        }

        .warta-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 3px 3px 10px rgba(0,0,0,0.5);
            margin-bottom: 1rem;
        }

        .warta-header p {
            letter-spacing: 3px;
            color: var(--gold);
            font-size: 1.2rem;
            text-transform: uppercase;
        }

        /* Warta Cards */
        .warta-container {
            margin-top: -50px;
            position: relative;
            z-index: 2;
            padding-bottom: 100px;
        }

        .warta-card {
            background: white;
            border: 2px solid var(--soft-gold);
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .warta-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 60px rgba(197, 160, 89, 0.3);
            border-color: var(--gold);
        }

        .warta-icon {
            background: linear-gradient(135deg, var(--dark) 0%, #1a1a1a 100%);
            color: var(--gold);
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            position: relative;
            overflow: hidden;
        }

        .warta-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(197, 160, 89, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .warta-card:hover .warta-icon::before {
            transform: translateX(100%);
        }

        .warta-content {
            padding: 30px;
        }

        .warta-content h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 1.5rem;
        }

        .warta-date {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .warta-date i {
            color: var(--gold);
        }

        .btn-download {
            background: linear-gradient(135deg, var(--gold) 0%, #B8935A 100%);
            color: white;
            border: none;
            width: 100%;
            padding: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-download:hover {
            background: linear-gradient(135deg, var(--dark) 0%, #1a1a1a 100%);
            color: var(--gold);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(197, 160, 89, 0.4);
        }

        .btn-back {
            background: transparent;
            border: 2px solid var(--gold);
            color: var(--gold);
            padding: 12px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: var(--gold);
            color: white;
            text-decoration: none;
            transform: translateX(-5px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .empty-state i {
            font-size: 5rem;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #666;
        }

        /* Footer Majestic */
        .footer-majestic {
            background: linear-gradient(135deg, var(--dark) 0%, #1a1a1a 100%);
            color: white;
            padding: 3rem 0 1.5rem;
            margin-top: 50px;
        }

        .footer-majestic::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, var(--gold) 50%, transparent 100%);
        }

        .copyright {
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(197, 160, 89, 0.2);
        }

        @media (max-width: 768px) {
            .warta-header h1 {
                font-size: 2.5rem;
            }

            .warta-icon {
                height: 150px;
                font-size: 40px;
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
                    <li class="nav-item"><a class="nav-link active" href="warta.php">Warta Jemaat</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#pelayanan">Pelayanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#kontak">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="warta-header">
        <div class="container text-center" data-aos="zoom-in" data-aos-duration="1200">
            <h1>Warta Jemaat</h1>
            <p>GPIB PENABUR SURAKARTA</p>
        </div>
    </header>

    <!-- Warta Cards -->
    <div class="warta-container">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <a href="index.html" class="btn-back" data-aos="fade-right">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>

            <div class="row">
                <?php
                if (mysqli_num_rows($result_warta) > 0) {
                    $delay = 0;
                    while ($row = mysqli_fetch_assoc($result_warta)) {
                        $tanggal = date('d F Y', strtotime($row['tanggal_warta']));
                        ?>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            <div class="warta-card">
                                <div class="warta-icon">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="warta-content">
                                    <h5><?php echo htmlspecialchars($row['judul']); ?></h5>
                                    <div class="warta-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo $tanggal; ?>
                                    </div>
                                    <a href="asset/docs/<?php echo htmlspecialchars($row['file_pdf']); ?>" 
                                       class="btn btn-download" download>
                                        <i class="fas fa-download"></i> DOWNLOAD PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php
                        $delay += 100;
                    }
                } else {
                    ?>
                    <!-- Empty State -->
                    <div class="col-12">
                        <div class="empty-state" data-aos="fade-up">
                            <i class="fas fa-file-pdf"></i>
                            <h3>Warta Jemaat Belum Tersedia</h3>
                            <p>Saat ini belum ada warta jemaat yang dapat diunduh. Silakan cek kembali nanti.</p>
                        </div>
                    </div>
                    
                    <!-- Sample Static Cards for Demo -->
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                        <div class="warta-card">
                            <div class="warta-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="warta-content">
                                <h5>Warta Jemaat 18 Januari 2026</h5>
                                <div class="warta-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    Minggu, 18 Januari 2026
                                </div>
                                <a href="asset/docs/warta_18jan2026.pdf" class="btn btn-download" download>
                                    <i class="fas fa-download"></i> DOWNLOAD PDF
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="warta-card">
                            <div class="warta-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="warta-content">
                                <h5>Warta Jemaat 11 Januari 2026</h5>
                                <div class="warta-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    Minggu, 11 Januari 2026
                                </div>
                                <a href="asset/docs/warta_11jan2026.pdf" class="btn btn-download" download>
                                    <i class="fas fa-download"></i> DOWNLOAD PDF
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="warta-card">
                            <div class="warta-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="warta-content">
                                <h5>Warta Jemaat 4 Januari 2026</h5>
                                <div class="warta-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    Minggu, 4 Januari 2026
                                </div>
                                <a href="asset/docs/warta_04jan2026.pdf" class="btn btn-download" download>
                                    <i class="fas fa-download"></i> DOWNLOAD PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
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
        AOS.init({
            duration: 1000,
            once: false
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>