<?php 
require_once "config/database.php";
require_once "includes/functions.php";

// mulai session kalo belum jalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ambil kategori buat dropdown
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $categories = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile Prodi MI - Politeknik Negeri Medan</title>

    <!-- Bootstrap CSS Offline -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    
    <!-- Custom CSS untuk Animasi -->
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --accent-color: #ff6b6b;
            --light-bg: #f8f9fa;
        }

        * {
            transition: all 0.3s ease;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff;
        }

        /* styling navbar */
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .navbar:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            color: var(--accent-color) !important;
        }

        .nav-link {
            position: relative;
            padding: 0.5rem 1rem !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: var(--accent-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .dropdown-menu {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            transition: all 0.3s ease;
            padding: 0.75rem 1.5rem;
        }

        .dropdown-item:hover {
            background-color: var(--light-bg);
            color: var(--accent-color);
            padding-left: 2rem;
        }

        /* efek fade in */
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

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* container nya */
        .container {
            animation: fadeInUp 0.6s ease-out;
        }

        /* animasi badge */
        .badge {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(255, 107, 107, 0.7);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(255, 107, 107, 0);
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR RESPONSIF -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <img src="assets/images/KOMPUTER.png" alt="Logo" style="height: 50px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/about.php">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/visi_misi.php">Visi & Misi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/programs.php">Program</a>
                </li>

                <!-- Dropdown Artikel dinamis dari DB -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="artikelDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">Artikel</a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="artikelDropdown">
                        <li><a class="dropdown-item" href="pages/artikel_list.php">Semua Artikel</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if ($categories): ?>
                            <?php foreach ($categories as $cat): ?>
                                <li><a class="dropdown-item" href="pages/artikel_list.php?cat=<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </a></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><a class="dropdown-item disabled">Tidak ada kategori</a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/events.php">Event</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/gallery.php">Gallery</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/clients.php">Klien Kami</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/contact.php">Kontak</a>
                </li>

                <li class="nav-item">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a class="nav-link" href="admin/index.php">Admin</a>
                    <?php else: ?>
                        <a class="nav-link" href="admin/login.php"><strong>Login</strong></a>
                    <?php endif; ?>
                </li>

            </ul>

        </div>
    </div>
</nav>

<main class="container mt-4">
