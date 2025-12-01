<?php
session_start();
require_once "../config/database.php";
require_once "../includes/functions.php";

// ambil kategori buat dropdown navbar
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    // abaikan error
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <title>Program & Layanan - Prodi Manajemen Informatika</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --bg-light: #f5f7fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
        }

        /* styling navbar */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: white !important;
        }

        .nav-link {
            color: white !important;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: white;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.3);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* styling breadcrumb */
        .breadcrumb-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 3rem;
        }

        .breadcrumb-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        /* styling konten */
        .content-section {
            padding: 2rem 0;
        }

        .programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .program-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border-top: 4px solid var(--primary-color);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .program-card:nth-child(1) { animation-delay: 0.05s; }
        .program-card:nth-child(2) { animation-delay: 0.1s; }
        .program-card:nth-child(3) { animation-delay: 0.15s; }
        .program-card:nth-child(4) { animation-delay: 0.2s; }
        .program-card:nth-child(5) { animation-delay: 0.25s; }
        .program-card:nth-child(6) { animation-delay: 0.3s; }

        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .program-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .program-card h3 {
            font-size: 1.3rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .program-card p {
            line-height: 1.8;
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        .cta-btn {
            display: inline-block;
            padding: 0.75rem 2rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* styling footer */
        footer {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 3rem;
        }

        footer a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        footer a:hover {
            opacity: 1;
        }

        footer h5 {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        footer ul {
            list-style: none;
            padding: 0;
        }

        footer li {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>

<?php include "../includes/navbar.php"; ?>

<!-- BREADCRUMB -->
<section class="breadcrumb-section">
    <div class="container">
        <h1>Program & Layanan</h1>
        <p style="opacity: 0.95; margin-top: 0.5rem;">Jelajahi berbagai program dan layanan kami</p>
    </div>
</section>

<!-- CONTENT -->
<section class="content-section">
    <div class="container">
        <div class="programs-grid">
            <div class="program-card">
                <div class="program-icon">📚</div>
                <h3>Program Akademik</h3>
                <p>Program Studi Manajemen Informatika menawarkan kurikulum terpadu yang menggabungkan teori dan praktik, dirancang mengikuti standar industri terkini. Mahasiswa mendapat kesempatan belajar di laboratorium dengan peralatan modern dan mentor berpengalaman.</p>
            </div>

            <div class="program-card">
                <div class="program-icon">💼</div>
                <h3>Pelatihan & Workshop</h3>
                <p>Kami menyelenggarakan berbagai pelatihan dan workshop yang melibatkan praktisi industri. Program ini dirancang untuk mengasah skill praktis mahasiswa dalam menghadapi tantangan dunia kerja yang dinamis.</p>
            </div>

            <div class="program-card">
                <div class="program-icon">🤝</div>
                <h3>Program Magang</h3>
                <p>Mahasiswa mendapat kesempatan magang di perusahaan-perusahaan terkemuka. Program ini membantu mahasiswa mendapatkan pengalaman kerja nyata dan memperluas jaringan profesional mereka.</p>
            </div>

            <div class="program-card">
                <div class="program-icon">🏆</div>
                <h3>Beasiswa & Penghargaan</h3>
                <p>Kami menyediakan berbagai program beasiswa untuk mahasiswa berprestasi serta penghargaan untuk pencapaian akademik dan non-akademik yang luar biasa.</p>
            </div>

            <div class="program-card">
                <div class="program-icon">🌐</div>
                <h3>Kemitraan Internasional</h3>
                <p>Melalui kerjasama dengan institusi pendidikan internasional, mahasiswa kami memiliki kesempatan untuk mengikuti student exchange dan mendapatkan sertifikasi internasional.</p>
            </div>

            <div class="program-card">
                <div class="program-icon">💻</div>
                <h3>Fasilitas Teknologi</h3>
                <p>Laboratorium informatika kami dilengkapi dengan perangkat keras dan lunak terkini, mendukung pembelajaran di berbagai bidang seperti networking, cybersecurity, dan software development.</p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="contact.php" class="cta-btn">Hubungi Kami Untuk Info Lebih Lanjut</a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <div style="margin-bottom: 1rem;">
                    <img src="../assets/images/KOMPUTER.png" alt="Logo Prodi" style="height: 50px; margin-bottom: 0.5rem;">
                </div>
                <p style="font-size: 0.9rem; opacity: 0.9;">Program Studi Manajemen Informatika menghasilkan profesional berkompeten di bidang teknologi informasi.</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Menu Utama</h5>
                <ul>
                    <li><a href="../index.php">Beranda</a></li>
                    <li><a href="about.php">Tentang Kami</a></li>
                    <li><a href="artikel_list.php">Artikel</a></li>
                    <li><a href="events.php">Event</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Konten</h5>
                <ul>
                    <li><a href="gallery.php">Galeri</a></li>
                    <li><a href="visi_misi.php">Visi & Misi</a></li>
                    <li><a href="programs.php">Program</a></li>
                    <li><a href="clients.php">Mitra</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Kontak</h5>
                <p style="font-size: 0.9rem; margin-bottom: 0.5rem;">📧 hapisbatubara@gmail.com</p>
                <p style="font-size: 0.9rem; margin-bottom: 0.5rem;">📞 088201657263</p>
                <p style="font-size: 0.9rem;">
                    <a href="contact.php">💬 Kirim Pesan</a>
                </p>
            </div>
        </div>
        <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 2rem 0;">
        <div style="text-align: center; opacity: 0.8; font-size: 0.9rem;">
            <p>&copy; 2024 Program Studi Manajemen Informatika. All Rights Reserved.</p>
            <p style="margin-top: 0.5rem; font-size: 0.85rem;">Design by Hafiz Batubara</p>
        </div>
    </div>
</footer>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>