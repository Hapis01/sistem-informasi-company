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
    <title>Daftar Artikel - Prodi Manajemen Informatika</title>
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

        .filter-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 3rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .article-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .article-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out forwards;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .article-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .article-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .article-card:hover .article-image {
            transform: scale(1.05);
        }

        .article-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .badge {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            padding: 0.4rem 0.8rem !important;
            font-size: 0.8rem !important;
            margin-bottom: 0.8rem !important;
            display: inline-block;
            width: fit-content;
        }

        .article-title {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 1rem;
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
            flex: 1;
            margin-bottom: 1rem;
        }

        .read-more {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .read-more:hover {
            color: var(--secondary-color);
            margin-left: 5px;
        }

        .pagination {
            justify-content: center;
            margin: 3rem 0;
        }

        .page-link {
            color: var(--primary-color);
            border-color: #ddd;
        }

        .page-link:hover {
            color: var(--secondary-color);
            background-color: var(--bg-light);
        }

        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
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
        <h1>Daftar Artikel</h1>
        <p style="opacity: 0.95; margin-top: 0.5rem;">Baca informasi terkini seputar prodi dan teknologi</p>
    </div>
</section>

<!-- CONTENT -->
<section class="content-section">
    <div class="container">
        <!-- FILTER BAR -->
        <div class="filter-bar">
            <label style="font-weight: 600; color: var(--text-dark);">🔍 Filter Kategori:</label>
            <form method="GET" action="" style="margin-top: 0.5rem;">
                <select name="cat" class="form-select" onchange="this.form.submit()" style="max-width: 300px;">
                    <option value="">-- Semua Kategori --</option>
                    <?php
                    try {
                        $categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
                        $current_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : null;
                        
                        foreach ($categories as $cat):
                    ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $current_cat == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                    <?php
                        endforeach;
                    } catch (Exception $e) {}
                    ?>
                </select>
            </form>
        </div>

        <!-- ARTICLES GRID -->
        <div class="article-grid">
            <?php
            try {
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $items_per_page = 6;
                
                // build query
                $where = '';
                $params = [];
                if (isset($_GET['cat']) && $_GET['cat'] !== '') {
                    $where = 'WHERE a.category_id = ?';
                    $params[] = (int)$_GET['cat'];
                }
                
                // hitung total
                $countQuery = "SELECT COUNT(*) as count FROM articles a $where";
                $countStmt = $pdo->prepare($countQuery);
                $countStmt->execute($params);
                $total = $countStmt->fetch()['count'];
                
                $pagination = get_pagination_info($page, $total, $items_per_page);
                
                // ambil artikel
                $query = "SELECT a.*, c.name as category_name 
                         FROM articles a 
                         LEFT JOIN categories c ON a.category_id = c.id 
                         $where 
                         ORDER BY a.created_at DESC 
                         LIMIT ? OFFSET ?";
                $params[] = $pagination['limit'];
                $params[] = $pagination['offset'];
                
                $stmt = $pdo->prepare($query);
                $stmt->execute($params);
                $articles = $stmt->fetchAll();
                
                if ($articles):
                    foreach ($articles as $article):
            ?>
            <div class="article-card">
                <?php if (!empty($article['image'])): ?>
                    <img src="../uploads/articles/<?php echo htmlspecialchars($article['image']); ?>" 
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
                    <a href="artikel_detail.php?id=<?php echo $article['id']; ?>" class="read-more">Baca Selengkapnya →</a>
                </div>
            </div>
            <?php
                    endforeach;
                else:
            ?>
            <div style="grid-column: 1 / -1; text-align: center; color: #95a5a6; padding: 3rem;">
                <p>Tidak ada artikel yang ditemukan.</p>
            </div>
            <?php
                endif;
            } catch (Exception $e) {
                echo '<div style="grid-column: 1 / -1; color: #e74c3c;">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>

        <!-- PAGINATION -->
        <?php if ($total > $items_per_page): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=1<?php echo isset($_GET['cat']) ? '&cat='.$_GET['cat'] : ''; ?>">Awal</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page-1; ?><?php echo isset($_GET['cat']) ? '&cat='.$_GET['cat'] : ''; ?>">← Sebelumnya</a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?><?php echo isset($_GET['cat']) ? '&cat='.$_GET['cat'] : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $pagination['total_pages']): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page+1; ?><?php echo isset($_GET['cat']) ? '&cat='.$_GET['cat'] : ''; ?>">Berikutnya →</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $pagination['total_pages']; ?><?php echo isset($_GET['cat']) ? '&cat='.$_GET['cat'] : ''; ?>">Akhir</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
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

