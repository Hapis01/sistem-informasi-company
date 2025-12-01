<?php
session_start();
require_once "../config/database.php";
require_once "../includes/functions.php";

// cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// ambil count pesan belum dibaca
$unread_messages = 0;
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts_messages WHERE is_read = 0");
    $unread_messages = $stmt->fetch()['count'];
} catch (Exception $e) {
    // abaikan error
}

// ambil statistik
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM articles");
    $articles_count = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM gallery");
    $gallery_count = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM events");
    $events_count = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM clients");
    $clients_count = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts_messages");
    $contacts_count = $stmt->fetch()['count'];
    
    // ambil artikel terbaru
    $stmt = $pdo->query("SELECT a.id, a.title, a.created_at, u.name as author 
                        FROM articles a 
                        LEFT JOIN users u ON a.user_id = u.id 
                        ORDER BY a.created_at DESC LIMIT 5");
    $recent_articles = $stmt->fetchAll();
    
    // ambil pesan kontak terbaru
    $stmt = $pdo->query("SELECT id, name, email, subject, created_at 
                        FROM contacts_messages 
                        ORDER BY created_at DESC LIMIT 5");
    $recent_messages = $stmt->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <title>Admin Dashboard - MI Politeknik</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        * {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        /* sidebar */
        .sidebar {
            background: linear-gradient(180deg, #1a252f 0%, #253647 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            padding: 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            animation: slideInLeft 0.5s ease;
            z-index: 1000;
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .sidebar-brand {
            padding: 2rem 1.5rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            color: white;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, transparent 100%);
        }

        .sidebar-brand h4 {
            margin: 0;
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }

        .sidebar-brand small {
            opacity: 0.7;
            font-size: 0.75rem;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.9rem 1.5rem;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            border-left: 4px solid transparent;
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }

        .sidebar-nav a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: -1;
        }

        .sidebar-nav a:hover::before {
            transform: translateX(0);
        }

        .sidebar-nav a:hover {
            color: white;
            border-left-color: #667eea;
            padding-left: 2rem;
        }

        .sidebar-nav a.active {
            background: linear-gradient(90deg, transparent 0%, rgba(102, 126, 234, 0.2) 100%);
            color: white;
            border-left-color: #667eea;
        }

        .sidebar-nav hr {
            margin: 1rem 0;
            border-color: rgba(255, 255, 255, 0.1);
        }

        /* konten utama */
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }

        /* navbar admin */
        .navbar-admin {
            background: white;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
            animation: slideInDown 0.5s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-admin h2 {
            margin: 0;
            color: #1a252f;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .navbar-admin-right {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .navbar-admin-right span {
            font-size: 0.95rem;
            color: #555;
        }

        .navbar-admin-right a {
            padding: 0.6rem 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .navbar-admin-right a::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .navbar-admin-right a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .navbar-admin-right a:hover::after {
            width: 300px;
            height: 300px;
        }

        /* header halaman */
        .page-header {
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.6s ease-out;
        }

        .page-header h1 {
            font-size: 2.2rem;
            color: #1a252f;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -1px;
        }

        .page-header p {
            color: #7f8c8d;
            margin: 0;
            font-size: 1rem;
        }

        /* grid statistik */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .card-stat {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border-top: 4px solid;
            animation: fadeInUp 0.6s ease-out;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .card-stat::before {
            content: '';
            position: absolute;
            top: 0;
            right: -50px;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            transition: all 0.5s ease;
        }

        .card-stat:hover::before {
            right: -30px;
            top: -30px;
        }

        .card-stat:nth-child(1) {
            animation-delay: 0.1s;
            border-top-color: #1976d2;
        }

        .card-stat:nth-child(2) {
            animation-delay: 0.2s;
            border-top-color: #7b1fa2;
        }

        .card-stat:nth-child(3) {
            animation-delay: 0.3s;
            border-top-color: #f57c00;
        }

        .card-stat:nth-child(4) {
            animation-delay: 0.4s;
            border-top-color: #388e3c;
        }

        .card-stat:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .card-stat:nth-child(1) .stat-icon {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1976d2;
        }

        .card-stat:nth-child(2) .stat-icon {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            color: #7b1fa2;
        }

        .card-stat:nth-child(3) .stat-icon {
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            color: #f57c00;
        }

        .card-stat:nth-child(4) .stat-icon {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            color: #388e3c;
        }

        .stat-title {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .stat-count {
            font-size: 2.8rem;
            font-weight: 800;
            color: #1a252f;
            margin-bottom: 1rem;
        }

        .card-stat > a {
            display: inline-block;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .card-stat:nth-child(1) > a {
            color: #1976d2;
            background: rgba(25, 118, 210, 0.1);
        }

        .card-stat:nth-child(1) > a:hover {
            background: rgba(25, 118, 210, 0.2);
            transform: translateX(4px);
        }

        .card-stat:nth-child(2) > a {
            color: #7b1fa2;
            background: rgba(123, 31, 162, 0.1);
        }

        .card-stat:nth-child(2) > a:hover {
            background: rgba(123, 31, 162, 0.2);
            transform: translateX(4px);
        }

        .card-stat:nth-child(3) > a {
            color: #f57c00;
            background: rgba(245, 124, 0, 0.1);
        }

        .card-stat:nth-child(3) > a:hover {
            background: rgba(245, 124, 0, 0.2);
            transform: translateX(4px);
        }

        .card-stat:nth-child(4) > a {
            color: #388e3c;
            background: rgba(56, 142, 60, 0.1);
        }

        .card-stat:nth-child(4) > a:hover {
            background: rgba(56, 142, 60, 0.2);
            transform: translateX(4px);
        }

        /* item-item terbaru */
        .recent-items {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            animation: fadeInUp 0.6s ease-out 0.5s both;
        }

        .recent-items h4 {
            margin-bottom: 1.5rem;
            color: #1a252f;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.5px;
        }

        .recent-item {
            padding: 1.2rem 0;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .recent-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.3s ease;
        }

        .recent-item:hover::before {
            transform: scaleY(1);
        }

        .recent-item:hover {
            padding-left: 1rem;
            background: rgba(102, 126, 234, 0.02);
        }

        .recent-item:last-child {
            border-bottom: none;
        }

        .recent-item-title {
            font-weight: 700;
            color: #1a252f;
            text-decoration: none;
            flex: 1;
            transition: all 0.3s ease;
        }

        .recent-item-title:hover {
            color: #667eea;
        }

        .recent-item-meta {
            text-align: right;
        }

        .recent-item-meta div {
            font-size: 0.9rem;
            color: #7f8c8d;
            font-weight: 600;
        }

        .recent-item-meta small {
            font-size: 0.8rem;
            color: #95a5a6;
            display: block;
            margin-top: 0.2rem;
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

        /* responsive styling */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .navbar-admin {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .navbar-admin-right {
                width: 100%;
                justify-content: space-between;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR NAVIGASI -->
<div class="sidebar">
    <div class="sidebar-brand">
        <h4>MI Admin</h4>
        <small>Panel Kontrol</small>
    </div>
    
    <div class="sidebar-nav">
        <a href="index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="categories.php"><i class="bi bi-list"></i> Kategori Artikel</a>
        <a href="articles.php"><i class="bi bi-newspaper"></i> Artikel</a>
        <a href="gallery.php"><i class="bi bi-images"></i> Gallery</a>
        <a href="events.php"><i class="bi bi-calendar-event"></i> Event</a>
        <a href="clients.php"><i class="bi bi-briefcase"></i> Klien/Mitra</a>
        <a href="profile.php"><i class="bi bi-person-circle"></i> Profile Prodi</a>
        <a href="contact.php"><i class="bi bi-telephone"></i> Kontak</a>
        <a href="messages.php"><i class="bi bi-chat-dots"></i> Pesan Masuk<?php if ($unread_messages > 0): ?><span style="display: inline-block; background: #ff6b6b; color: white; padding: 2px 6px; border-radius: 12px; font-size: 0.75rem; margin-left: 0.5rem;"><?php echo $unread_messages; ?></span><?php endif; ?></a>
        <a href="users.php"><i class="bi bi-people"></i> Kelola User</a>
        <hr style="border-color: rgba(255, 255, 255, 0.1);">
        <a href="logout.php" style="color: #ff6b6b;"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- NAVBAR -->
    <div class="navbar-admin">
        <h2>Dashboard</h2>
        <div class="navbar-admin-right">
            <span style="color: #2c3e50; font-weight: 600;">
                <?php echo htmlspecialchars($_SESSION['user_name']); ?> (<?php echo htmlspecialchars($_SESSION['user_role']); ?>)
            </span>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h1>Selamat Datang di Dashboard Admin</h1>
        <p>Kelola konten website Prodi MI dengan mudah</p>
    </div>

    <!-- STATISTICS GRID -->
    <div class="stats-grid">
        <!-- Artikel -->
        <div class="card-stat">
            <div class="stat-icon articles">📰</div>
            <div class="stat-title">Total Artikel</div>
            <div class="stat-count"><?php echo $articles_count; ?></div>
            <a href="articles.php" style="color: #1976d2; text-decoration: none; font-size: 0.9rem;">
                Kelola Artikel →
            </a>
        </div>

        <!-- Gallery -->
        <div class="card-stat">
            <div class="stat-icon gallery">🖼️</div>
            <div class="stat-title">Total Foto Gallery</div>
            <div class="stat-count"><?php echo $gallery_count; ?></div>
            <a href="gallery.php" style="color: #7b1fa2; text-decoration: none; font-size: 0.9rem;">
                Kelola Gallery →
            </a>
        </div>

        <!-- Events -->
        <div class="card-stat">
            <div class="stat-icon events">📅</div>
            <div class="stat-title">Total Event</div>
            <div class="stat-count"><?php echo $events_count; ?></div>
            <a href="events.php" style="color: #f57c00; text-decoration: none; font-size: 0.9rem;">
                Kelola Event →
            </a>
        </div>

        <!-- Clients -->
        <div class="card-stat">
            <div class="stat-icon clients">🤝</div>
            <div class="stat-title">Total Klien/Mitra</div>
            <div class="stat-count"><?php echo $clients_count; ?></div>
            <a href="clients.php" style="color: #388e3c; text-decoration: none; font-size: 0.9rem;">
                Kelola Klien →
            </a>
        </div>

        <!-- Contact Messages -->
        <div class="card-stat">
            <div class="stat-icon contacts">💬</div>
            <div class="stat-title">Pesan Kontak</div>
            <div class="stat-count"><?php echo $contacts_count; ?></div>
            <a href="messages.php" style="color: #d32f2f; text-decoration: none; font-size: 0.9rem;">
                Lihat Pesan →
            </a>
        </div>
    </div>

    <!-- RECENT ARTICLES -->
    <div class="recent-items">
        <h4>Artikel Terbaru</h4>
        <?php if ($recent_articles): ?>
            <?php foreach ($recent_articles as $item): ?>
                <div class="recent-item">
                    <a href="articles.php?edit=<?php echo $item['id']; ?>" class="recent-item-title">
                        <?php echo htmlspecialchars($item['title']); ?>
                    </a>
                    <div class="recent-item-meta">
                        <div><?php echo htmlspecialchars($item['author'] ?? 'Unknown'); ?></div>
                        <small><?php echo time_ago($item['created_at']); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #95a5a6;">Belum ada artikel. <a href="articles.php">Buat artikel baru</a></p>
        <?php endif; ?>
    </div>

    <!-- RECENT CONTACT MESSAGES -->
    <div class="recent-items">
        <h4>Pesan Kontak Terbaru</h4>
        <?php if ($recent_messages): ?>
            <?php foreach ($recent_messages as $item): ?>
                <div class="recent-item">
                    <div class="recent-item-title" style="margin: 0; color: #2c3e50; font-weight: 600;">
                        <?php echo htmlspecialchars(substr($item['subject'], 0, 50)); ?>
                        <?php if (strlen($item['subject']) > 50) echo '...'; ?>
                    </div>
                    <div class="recent-item-meta">
                        <div><?php echo htmlspecialchars($item['name']); ?> <small style="color: #95a5a6;">(<?php echo htmlspecialchars($item['email']); ?>)</small></div>
                        <small><?php echo time_ago($item['created_at']); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #95a5a6;">Belum ada pesan. <a href="contact.php">Lihat halaman kontak</a></p>
        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>