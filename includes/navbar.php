<?php
// ambil kategori buat navbar dropdown (kalo belum diambil)
if (!isset($categories)) {
    $categories = [];
    try {
        $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
        $categories = $stmt->fetchAll();
    } catch (Exception $e) {
        // abaikan error
    }
}

// tentuin halaman aktif buat highlight link
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?php echo strpos($current_page, 'index.php') === false ? '../' : ''; ?>index.php">
            <img src="<?php echo strpos($current_page, 'index.php') === false ? '../' : ''; ?>assets/images/KOMPUTER.png" alt="Logo" style="height: 50px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="<?php echo strpos($current_page, 'index.php') === false ? '../' : ''; ?>index.php">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        Tentang
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>about.php">Tentang Kami</a></li>
                        <li><a class="dropdown-item" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>visi_misi.php">Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>programs.php">Program & Layanan</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="artikelDropdown" role="button" data-bs-toggle="dropdown">
                        Artikel
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="artikelDropdown">
                        <li><a class="dropdown-item" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>artikel_list.php">Semua Artikel</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if ($categories): ?>
                            <?php foreach ($categories as $cat): ?>
                                <li><a class="dropdown-item" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>artikel_list.php?category=<?php echo urlencode($cat['id']); ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </a></li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>events.php">Event</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>gallery.php">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>clients.php">Mitra</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo strpos($current_page, 'index.php') === false ? '' : 'pages/'; ?>contact.php">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo strpos($current_page, 'index.php') === false ? '../' : ''; ?>admin/login.php">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
