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

// ambil event detail
$event = null;
$error = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $event = $stmt->fetch();
        
        if (!$event) {
            $error = 'Event tidak ditemukan';
        }
    } catch (Exception $e) {
        $error = 'Error loading event';
    }
} else {
    $error = 'ID event tidak valid';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <title><?php echo htmlspecialchars($event['title'] ?? 'Event'); ?> - Prodi Manajemen Informatika</title>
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
            font-size: 2rem;
            font-weight: 700;
        }

        /* styling konten */
        .content-section {
            padding: 2rem 0;
        }

        .event-header {
            margin-bottom: 2rem;
        }

        .event-meta-info {
            display: flex;
            gap: 2rem;
            margin: 1rem 0 2rem 0;
            flex-wrap: wrap;
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .event-featured-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            animation: fadeInUp 0.6s ease-out;
        }

        .event-content {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #333;
        }

        .event-content h2 {
            font-size: 1.8rem;
            color: var(--text-dark);
            margin: 2rem 0 1rem 0;
            font-weight: 700;
        }

        .event-content h3 {
            font-size: 1.4rem;
            color: var(--text-dark);
            margin: 1.5rem 0 0.75rem 0;
            font-weight: 700;
        }

        .event-content p {
            margin-bottom: 1rem;
        }

        .sidebar {
            background: var(--bg-light);
            padding: 2rem;
            border-radius: 12px;
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .sidebar-title {
            color: var(--text-dark);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .related-events {
            margin-top: 3rem;
            padding-top: 3rem;
            border-top: 1px solid #ecf0f1;
        }

        .related-events h3 {
            margin-bottom: 1.5rem;
        }

        .related-event {
            padding: 1rem;
            margin-bottom: 1rem;
            background: white;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            gap: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .related-event:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateX(5px);
        }

        .related-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .related-content {
            flex: 1;
        }

        .related-content a {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .related-content a:hover {
            color: var(--primary-color);
        }

        .sidebar-event {
            padding: 1rem 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .sidebar-event:last-child {
            border-bottom: none;
        }

        .sidebar-event a {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: block;
        }

        .sidebar-event a:hover {
            color: var(--primary-color);
        }

        .sidebar-date {
            font-size: 0.8rem;
            color: #95a5a6;
            margin-top: 0.25rem;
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
        <h1><?php echo $event ? htmlspecialchars($event['title']) : 'Event'; ?></h1>
        <p style="opacity: 0.95; margin-top: 0.5rem;">Lihat detail acara</p>
    </div>
</section>

<!-- CONTENT -->
<section class="content-section">
    <div class="container">
        <?php if ($event): ?>
            <div class="row">
                <!-- MAIN EVENT -->
                <div class="col-lg-8">
                    <article>
                        <header class="event-header">
                            <div class="event-meta-info">
                                <div>
                                    <strong>Tanggal:</strong> <?php echo format_date($event['event_date']); ?>
                                </div>
                                <div>
                                    <strong>Dipublikasikan:</strong> <?php echo format_date($event['created_at']); ?>
                                </div>
                            </div>
                        </header>

                        <?php if (!empty($event['image'])): ?>
                            <img src="../uploads/events/<?php echo htmlspecialchars($event['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($event['title']); ?>" 
                                 class="event-featured-image">
                        <?php else: ?>
                            <div class="event-featured-image" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🎉</div>
                        <?php endif; ?>

                        <div class="event-content">
                            <?php echo nl2br(htmlspecialchars($event['description'])); ?>
                        </div>
                    </article>

                    <!-- RELATED EVENTS BELOW -->
                    <section class="related-events">
                        <h3>Event Lainnya</h3>
                        <div class="row g-3">
                            <?php
                            try {
                                $stmt = $pdo->prepare("
                                    SELECT *
                                    FROM events
                                    WHERE id != ?
                                    ORDER BY event_date DESC
                                    LIMIT 3
                                ");
                                $stmt->execute([$event['id']]);
                                $related = $stmt->fetchAll();
                                
                                if ($related):
                                    foreach ($related as $rel):
                            ?>
                            <div class="col-md-4">
                                <div class="related-event">
                                    <?php if (!empty($rel['image'])): ?>
                                        <img src="../uploads/events/<?php echo htmlspecialchars($rel['image']); ?>" 
                                             class="related-thumb">
                                    <?php else: ?>
                                        <div class="related-thumb" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">🎊</div>
                                    <?php endif; ?>
                                    <div class="related-content">
                                        <a href="event_detail.php?id=<?php echo $rel['id']; ?>">
                                            <?php echo htmlspecialchars(truncate($rel['title'], 50)); ?>
                                        </a>
                                        <p style="font-size: 0.85rem; color: #95a5a6; margin: 0.25rem 0 0 0;">
                                            📅 <?php echo format_date($rel['event_date']); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php
                                    endforeach;
                                else:
                            ?>
                            <div class="col-12" style="text-align: center; color: #95a5a6; padding: 2rem;">
                                <p>Tidak ada event lainnya.</p>
                            </div>
                            <?php
                                endif;
                            } catch (Exception $e) {
                                echo '<div class="alert alert-warning">Error loading related events</div>';
                            }
                            ?>
                        </div>
                    </section>
                </div>

                <!-- SIDEBAR -->
                <div class="col-lg-4">
                    <div class="sidebar">
                        <h5 class="sidebar-title">Event Mendatang</h5>
                        <?php
                        try {
                            $stmt = $pdo->prepare("
                                SELECT *
                                FROM events
                                WHERE id != ?
                                ORDER BY event_date DESC
                                LIMIT 5
                            ");
                            $stmt->execute([$event['id']]);
                            $others = $stmt->fetchAll();
                            
                            if ($others):
                                foreach ($others as $other):
                        ?>
                        <div class="sidebar-event">
                            <a href="event_detail.php?id=<?php echo $other['id']; ?>">
                                <?php echo htmlspecialchars(truncate($other['title'], 50)); ?>
                            </a>
                            <p class="sidebar-date">📅 <?php echo format_date($other['event_date']); ?></p>
                        </div>
                        <?php
                                endforeach;
                            else:
                        ?>
                        <p style="color: #95a5a6; text-align: center; padding: 1rem 0;">Tidak ada event lain.</p>
                        <?php
                            endif;
                        } catch (Exception $e) {
                            echo '<p style="color: #e74c3c;">Error loading events</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                <h4 class="alert-heading">⚠️ Oops!</h4>
                <p><?php echo htmlspecialchars($error); ?></p>
                <hr>
                <p class="mb-0"><a href="events.php" class="btn btn-sm btn-primary">← Kembali ke Daftar Event</a></p>
            </div>
        <?php endif; ?>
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
