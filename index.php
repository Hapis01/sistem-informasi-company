<?php
// mulai session sama buka database
session_start();
require_once "config/database.php";
require_once "includes/functions.php";

// ambil kategori buat dropdown navbar
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    // kalo ada error, abaikan aja
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <title>Beranda - Prodi Manajemen Informatika</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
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
            background-color: white;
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

        /* layout utama */
        .main-content {
            display: grid;
            grid-template-columns: 1fr;
            min-height: calc(100vh - 56px);
        }

        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }

        /* bagian hero */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(20px); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .hero-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-slider {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            z-index: 2;
        }

        .hero-slider-container {
            display: flex;
            height: 100%;
            animation: slide 12s infinite;
        }

        .hero-slide {
            min-width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .hero-slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        @keyframes slide {
            0% { transform: translateX(0); }
            25% { transform: translateX(0); }
            33.33% { transform: translateX(-100%); }
            58.33% { transform: translateX(-100%); }
            66.66% { transform: translateX(-200%); }
            91.66% { transform: translateX(-200%); }
            100% { transform: translateX(0); }
        }

        .hero-slider-nav {
            position: absolute;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.8rem;
            z-index: 3;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid white;
        }

        .slider-dot.active {
            background: white;
            transform: scale(1.3);
        }

        @media (max-width: 992px) {
            .hero-wrapper {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-slider {
                aspect-ratio: 4 / 3;
            }
        }

        @media (max-width: 768px) {
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease-out 0.4s both;
            opacity: 0.95;
        }

        .hero-buttons {
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .hero-buttons .btn {
            margin: 0.5rem;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            background-color: #f8f9fa !important;
        }

        .btn-outline-light {
            border-color: white;
        }

        .btn-outline-light:hover {
            background-color: white;
            color: var(--secondary-color) !important;
            border-color: white;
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

        /* bagian statistik */
        .stats-section {
            padding: 4rem 0;
            background: white;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            border-radius: 12px;
            background: linear-gradient(135deg, #f0f4ff 0%, #f5e6ff 100%);
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out forwards;
            border-left: 4px solid var(--primary-color);
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-label {
            color: var(--text-light);
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        /* bagian artikel */
        .articles-section {
            padding: 4rem 0;
            background: var(--bg-light);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .section-subtitle {
            color: var(--text-light);
            margin-bottom: 3rem;
            margin-top: 2rem;
        }

        .article-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out forwards;
            height: 100%;
        }

        .article-card:nth-child(1) { animation-delay: 0.1s; }
        .article-card:nth-child(2) { animation-delay: 0.2s; }
        .article-card:nth-child(3) { animation-delay: 0.3s; }

        .article-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .article-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .article-card:hover .article-image {
            transform: scale(1.05);
        }

        .article-body {
            padding: 1.5rem;
        }

        .badge {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            padding: 0.4rem 0.8rem !important;
            font-size: 0.8rem !important;
            margin-bottom: 0.8rem !important;
        }

        .article-title {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .article-card:hover .article-title {
            color: var(--primary-color);
        }

        .article-meta {
            font-size: 0.85rem;
            color: #95a5a6;
            margin-bottom: 1rem;
        }

        .article-excerpt {
            color: var(--text-light);
            line-height: 1.6;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .cta-btn {
            display: inline-block;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .cta-btn:hover {
            color: var(--secondary-color);
            margin-left: 5px;
        }

        /* bagian call to action */
        .cta-section {
            text-align: center;
            margin-top: 3rem;
        }

        .btn-primary-custom {
            display: inline-block;
            padding: 0.75rem 2.5rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* link-link cepat */
        .quick-links-section {
            padding: 4rem 0;
            background: white;
        }

        .link-card {
            text-align: center;
            padding: 2rem;
            border-radius: 12px;
            background: white;
            border: 2px solid var(--bg-light);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .link-card:nth-child(1) { animation-delay: 0.1s; }
        .link-card:nth-child(2) { animation-delay: 0.2s; }
        .link-card:nth-child(3) { animation-delay: 0.3s; }
        .link-card:nth-child(4) { animation-delay: 0.4s; }

        .link-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.1);
            transform: translateY(-5px);
        }

        .link-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .link-card a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .link-card:hover a {
            color: var(--primary-color);
        }

        .link-card p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>

<?php include "includes/navbar.php"; ?>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="hero-wrapper">
            <!-- CONTENT -->
            <div class="hero-content">
                <h1>Program Studi<br>Manajemen Informatika</h1>
                <p>Membangun generasi profesional di bidang Teknologi Informasi</p>
                <div class="hero-buttons">
                    <a href="pages/about.php" class="btn btn-light">Tentang Kami</a>
                    <a href="pages/artikel_list.php" class="btn btn-outline-light">Baca Artikel</a>
                </div>
            </div>

            <!-- SLIDER -->
            <div class="hero-slider">
                <div class="hero-slider-container" id="heroSliderContainer">
                    <div class="hero-slide" style="background-image: url('assets/images/slide1.jpg');"></div>
                    <div class="hero-slide" style="background-image: url('assets/images/slide2.jpg');"></div>
                    <div class="hero-slide" style="background-image: url('assets/images/slide3.jpg');"></div>
                </div>
                <div class="hero-slider-nav">
                    <span class="slider-dot active" onclick="goToSlide(0)"></span>
                    <span class="slider-dot" onclick="goToSlide(1)"></span>
                    <span class="slider-dot" onclick="goToSlide(2)"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTICS SECTION -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Lulusan Berprestasi</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Mitra Industri</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number">20+</div>
                    <div class="stat-label">Tahun Berpengalaman</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Terakreditasi Unggul</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ARTICLES SECTION -->
<section class="articles-section">
    <div class="container">
        <h2 class="section-title">Artikel Terbaru</h2>
        <p class="section-subtitle">Dapatkan informasi terkini tentang perkembangan prodi dan teknologi</p>

        <div class="row">
            <?php
            try {
                $stmt = $pdo->query("
                    SELECT a.*, c.name as category_name 
                    FROM articles a 
                    LEFT JOIN categories c ON a.category_id = c.id 
                    ORDER BY a.created_at DESC 
                    LIMIT 3
                ");
                $articles = $stmt->fetchAll();
                
                if ($articles):
                    foreach ($articles as $article):
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="article-card">
                    <?php if (!empty($article['image'])): ?>
                        <img src="uploads/articles/<?php echo htmlspecialchars($article['image']); ?>" 
                             alt="<?php echo htmlspecialchars($article['title']); ?>" 
                             class="article-image">
                    <?php else: ?>
                        <div class="article-image" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);"></div>
                    <?php endif; ?>
                    <div class="article-body">
                        <?php if ($article['category_name']): ?>
                            <span class="badge"><?php echo htmlspecialchars($article['category_name']); ?></span>
                        <?php endif; ?>
                        <h5 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h5>
                        <p class="article-meta">📅 <?php echo format_date($article['created_at']); ?></p>
                        <p class="article-excerpt"><?php echo htmlspecialchars(truncate($article['excerpt'] ?? $article['content'], 120)); ?></p>
                        <a href="pages/artikel_detail.php?id=<?php echo $article['id']; ?>" class="cta-btn">Baca Selengkapnya →</a>
                    </div>
                </div>
            </div>
            <?php
                    endforeach;
                else:
            ?>
            <div class="col-12">
                <p style="text-align: center; color: #95a5a6; padding: 2rem;">Belum ada artikel. Silakan check kembali nanti.</p>
            </div>
            <?php
                endif;
            } catch (Exception $e) {
                echo '<div class="col-12"><p style="text-align: center; color: #e74c3c;">Error loading articles</p></div>';
            }
            ?>
        </div>

        <div class="cta-section">
            <a href="pages/artikel_list.php" class="btn-primary-custom">Lihat Semua Artikel</a>
        </div>
    </div>
</section>

<!-- QUICK LINKS SECTION -->
<section class="quick-links-section">
    <div class="container">
        <h2 class="section-title">Jelajahi</h2>
        <p class="section-subtitle">Akses cepat ke bagian-bagian penting kami</p>

        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="link-card">
                    <div class="link-icon">🎓</div>
                    <a href="pages/about.php">Tentang Program</a>
                    <p>Kenali program studi kami lebih dekat</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="link-card">
                    <div class="link-icon">📸</div>
                    <a href="pages/gallery.php">Galeri Foto</a>
                    <p>Melihat aktivitas dan fasilitas kampus</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="link-card">
                    <div class="link-icon">🎉</div>
                    <a href="pages/events.php">Event & Acara</a>
                    <p>Ikuti kegiatan menarik kami</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="link-card">
                    <div class="link-icon">💬</div>
                    <a href="pages/contact.php">Hubungi Kami</a>
                    <p>Kirim pesan dan pertanyaan Anda</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 3rem 0 1rem; margin-top: 2rem;">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <div style="margin-bottom: 1rem;">
                    <img src="assets/images/KOMPUTER.png" alt="Logo Prodi" style="height: 50px; margin-bottom: 0.5rem;">
                </div>
                <p style="font-size: 0.9rem; opacity: 0.9;">Program Studi Manajemen Informatika menghasilkan profesional berkompeten di bidang teknologi informasi.</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 style="font-weight: 700; margin-bottom: 1rem;">Menu Utama</h5>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="index.php" style="color: white; text-decoration: none; opacity: 0.8;">Beranda</a></li>
                    <li><a href="pages/about.php" style="color: white; text-decoration: none; opacity: 0.8;">Tentang Kami</a></li>
                    <li><a href="pages/artikel_list.php" style="color: white; text-decoration: none; opacity: 0.8;">Artikel</a></li>
                    <li><a href="pages/events.php" style="color: white; text-decoration: none; opacity: 0.8;">Event</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 style="font-weight: 700; margin-bottom: 1rem;">Konten</h5>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="pages/gallery.php" style="color: white; text-decoration: none; opacity: 0.8;">Galeri</a></li>
                    <li><a href="pages/visi_misi.php" style="color: white; text-decoration: none; opacity: 0.8;">Visi & Misi</a></li>
                    <li><a href="pages/programs.php" style="color: white; text-decoration: none; opacity: 0.8;">Program</a></li>
                    <li><a href="pages/clients.php" style="color: white; text-decoration: none; opacity: 0.8;">Mitra</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 style="font-weight: 700; margin-bottom: 1rem;">Kontak</h5>
                <p style="font-size: 0.9rem; margin-bottom: 0.5rem;">📧 hapisbatubara@gmail.com</p>
                <p style="font-size: 0.9rem; margin-bottom: 0.5rem;">📞 088201657263</p>
                <p style="font-size: 0.9rem;">
                    <a href="pages/contact.php" style="color: white; text-decoration: none;">💬 Kirim Pesan</a>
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

<!-- SCRIPTS -->
<script src="js/bootstrap.bundle.min.js"></script>
<script>
    // smooth scroll buat anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // fungsi slider hero
    let currentSlide = 0;
    const totalSlides = 3;
    const sliderContainer = document.getElementById('heroSliderContainer');
    const sliderDots = document.querySelectorAll('.slider-dot');

    function goToSlide(n) {
        currentSlide = n % totalSlides;
        if (sliderContainer) {
            sliderContainer.style.animation = 'none';
            sliderContainer.offsetHeight; // Trigger reflow
            sliderContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
            sliderContainer.style.animation = 'none';
            
            // Update dots
            sliderDots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    // auto geser setiap 4 detik (total 12 detik buat 3 slides)
    setInterval(nextSlide, 4000);

</script>

</body>
</html>
