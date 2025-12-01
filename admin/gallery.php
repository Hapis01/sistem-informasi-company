<?php
session_start();
require_once "../config/database.php";
require_once "../includes/functions.php";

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

$error = '';
$success = '';
$gallery = [];
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$items_per_page = 12;

// buat folder upload
if (!is_dir('../uploads/gallery')) {
    mkdir('../uploads/gallery', 0755, true);
}

// handle delete gambar
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("SELECT filename FROM gallery WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $item = $stmt->fetch();
        
        if ($item) {
            delete_image($item['filename'], '../uploads/gallery/');
        }
        
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $success = 'Foto berhasil dihapus';
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// ambil info pagination
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM gallery");
    $total = $stmt->fetch()['count'];
    $pagination = get_pagination_info($page, $total, $items_per_page);
    
    $stmt = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC LIMIT {$pagination['limit']} OFFSET {$pagination['offset']}");
    $gallery = $stmt->fetchAll();
} catch (Exception $e) {
    $error = 'Error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <title>Kelola Gallery - Admin</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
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

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            background: linear-gradient(180deg, #1a252f 0%, #253647 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            animation: slideInLeft 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
        }

        .sidebar-nav a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .sidebar-nav a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, #667eea, #764ba2);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.3s ease;
        }

        .sidebar-nav a:hover, .sidebar-nav a.active {
            background-color: rgba(102, 126, 234, 0.15);
            color: white;
            padding-left: 2rem;
        }

        .sidebar-nav a:hover::before, .sidebar-nav a.active::before {
            transform: scaleY(1);
        }

        .main-content {
            margin-left: 250px;
            padding: 2rem;
            animation: slideInDown 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-top: 4px solid #7b1fa2;
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 2rem;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(123, 31, 162, 0.2);
            transform: translateY(-4px);
        }

        .form-control {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            border-color: #7b1fa2;
            box-shadow: 0 0 0 3px rgba(123, 31, 162, 0.15);
        }

        .btn {
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.3s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c73f2e 0%, #a93226 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(231, 76, 60, 0.4);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .gallery-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(135deg, #ecf0f1 0%, #d5dbdb 100%);
            aspect-ratio: 1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: zoomIn 0.5s cubic-bezier(0.4, 0, 0.2, 1) backwards;
        }

        .gallery-item:nth-child(1) { animation-delay: 0.1s; }
        .gallery-item:nth-child(2) { animation-delay: 0.2s; }
        .gallery-item:nth-child(3) { animation-delay: 0.3s; }
        .gallery-item:nth-child(4) { animation-delay: 0.4s; }
        .gallery-item:nth-child(5) { animation-delay: 0.5s; }
        .gallery-item:nth-child(6) { animation-delay: 0.6s; }
        .gallery-item:nth-child(n+7) { animation-delay: 0.7s; }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-item:hover {
            box-shadow: 0 12px 30px rgba(123, 31, 162, 0.3);
            transform: translateY(-8px) rotate(-2deg);
        }

        .gallery-item:hover img {
            transform: scale(1.1) rotate(2deg);
        }

        .gallery-item-actions {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.9));
            padding: 1rem 0.5rem 0.5rem 0.5rem;
            display: flex;
            gap: 0.5rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-item:hover .gallery-item-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .gallery-item-actions a {
            flex: 1;
            padding: 0.5rem;
            text-align: center;
            color: white;
            text-decoration: none;
            font-size: 0.8rem;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .gallery-item-actions a:hover {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            border-color: rgba(255, 255, 255, 0.5);
            transform: scale(1.05);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
            animation: slideInDown 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1); text-align: center; color: white;">
        <h4 style="margin: 0; font-weight: 700;">MI Admin</h4>
    </div>
    
    <div class="sidebar-nav">
        <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="categories.php"><i class="bi bi-list"></i> Kategori Artikel</a>
        <a href="articles.php"><i class="bi bi-newspaper"></i> Artikel</a>
        <a href="gallery.php" class="active"><i class="bi bi-images"></i> Gallery</a>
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
    <h1 class="page-title">Kelola Gallery Foto</h1>
    <p style="color: #7f8c8d; margin-bottom: 2rem;">Unggah dan kelola foto kegiatan prodi</p>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 class="page-title">Kelola Gallery</h1>
            <p style="color: #7f8c8d; margin: 0;">Tambah, edit, atau hapus foto gallery</p>
        </div>
        <a href="gallery_form.php" class="btn btn-primary">+ Foto Baru</a>
    </div>

    <!-- GALLERY GRID -->
    <div class="card">
        <div class="card-header bg-light" style="padding: 1.5rem;">
            <h5 style="margin: 0; color: #2c3e50;">Foto Gallery (<?php echo isset($pagination) ? $pagination['total_pages'] * 12 : count($gallery); ?>)</h5>
        </div>
        <div class="card-body">
            <?php if ($gallery): ?>
                <div class="gallery-grid">
                    <?php foreach ($gallery as $item): ?>
                        <div class="gallery-item">
                            <img src="../uploads/gallery/<?php echo htmlspecialchars($item['filename']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title'] ?? 'Photo'); ?>"
                                 title="<?php echo htmlspecialchars($item['caption'] ?? ''); ?>">
                            <div class="gallery-item-actions">
                                <a href="gallery_form.php?edit=<?php echo $item['id']; ?>" 
                                   style="background: #667eea;">Edit</a>
                                <a href="gallery.php?delete=<?php echo $item['id']; ?>" 
                                   onclick="return confirm('Hapus foto ini?')"
                                   style="background: #ff6b6b;">Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color: #95a5a6; text-align: center; padding: 2rem;">Belum ada foto di gallery. <a href="gallery_form.php">Tambah foto baru</a></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- PAGINATION -->
    <?php if ($pagination['total_pages'] > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination">
                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="gallery.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>