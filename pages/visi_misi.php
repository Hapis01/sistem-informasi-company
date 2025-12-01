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
    <title>Visi & Misi - Prodi Manajemen Informatika</title>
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

        /* grid visi misi */
        .vm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .vm-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border-top: 4px solid var(--primary-color);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .vm-card:nth-child(2) {
            border-top-color: var(--secondary-color);
            animation-delay: 0.2s;
        }

        .vm-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .vm-card h3 {
            font-size: 1.8rem;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .vm-card p {
            line-height: 1.8;
            color: var(--text-light);
            margin-bottom: 1rem;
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
        <h1>Visi & Misi</h1>
        <p style="opacity: 0.95; margin-top: 0.5rem;">Komitmen kami untuk masa depan</p>
    </div>
</section>

<!-- CONTENT -->
<section style="padding: 3rem 0;">
    <div class="container">
        <div class="vm-grid">
            <?php
            try {
                $profile = $pdo->query("SELECT * FROM profile WHERE id = 1")->fetch();
                
                if ($profile && !empty($profile['vision'])):
            ?>
                    <div class="vm-card">
                        <h3>Visi</h3>
                        <p><?php echo nl2br(htmlspecialchars($profile['vision'])); ?></p>
                    </div>
            <?php
                endif;
                
                if ($profile && !empty($profile['mission'])):
            ?>
                    <div class="vm-card">
                        <h3>Misi</h3>
                        <p><?php echo nl2br(htmlspecialchars($profile['mission'])); ?></p>
                    </div>
            <?php
                endif;
                
                if (!$profile || (empty($profile['vision']) && empty($profile['mission']))):
            ?>
                    <div style="grid-column: 1 / -1; text-align: center; color: #95a5a6; padding: 2rem;">
                        <p>Visi dan misi belum tersedia.</p>
                    </div>
            <?php
                endif;
            } catch (Exception $e) {
                echo '<div style="grid-column: 1 / -1; color: #e74c3c;">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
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