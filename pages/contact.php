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

$form_data = [];
$form_errors = [];
$form_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST'):
    $form_data = [
        'name' => isset($_POST['name']) ? trim($_POST['name']) : '',
        'email' => isset($_POST['email']) ? trim($_POST['email']) : '',
        'subject' => isset($_POST['subject']) ? trim($_POST['subject']) : '',
        'message' => isset($_POST['message']) ? trim($_POST['message']) : ''
    ];
    
    // validasi
    if (empty($form_data['name'])) {
        $form_errors[] = 'Nama harus diisi';
    }
    if (empty($form_data['email']) || !filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $form_errors[] = 'Email tidak valid';
    }
    if (empty($form_data['subject'])) {
        $form_errors[] = 'Subjek harus diisi';
    }
    if (empty($form_data['message'])) {
        $form_errors[] = 'Pesan harus diisi';
    }
    
    // kalo ga ada error, save ke database
    if (empty($form_errors)):
        try {
            $stmt = $pdo->prepare("
                INSERT INTO contacts_messages (name, email, subject, message, created_at)
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                htmlspecialchars($form_data['name']),
                htmlspecialchars($form_data['email']),
                htmlspecialchars($form_data['subject']),
                htmlspecialchars($form_data['message'])
            ]);
            $form_success = true;
            $form_data = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
        } catch (Exception $e) {
            $form_errors[] = 'Terjadi kesalahan saat mengirim pesan: ' . htmlspecialchars($e->getMessage());
        }
    endif;
endif;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <title>Hubungi Kami - Prodi Manajemen Informatika</title>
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

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin: 2rem 0;
        }

        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
        }

        .contact-info {
            animation: fadeInUp 0.6s ease-out 0.1s both;
        }

        .contact-form-wrapper {
            animation: fadeInUp 0.6s ease-out 0.2s both;
        }

        .contact-info h2,
        .contact-form-wrapper h2 {
            color: var(--text-dark);
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .contact-item {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #ecf0f1;
        }

        .contact-item:last-child {
            border-bottom: none;
        }

        .contact-label {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .contact-value {
            color: var(--primary-color);
            font-size: 1.05rem;
            word-break: break-word;
        }

        .contact-value a {
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .contact-value a:hover {
            color: var(--secondary-color);
        }

        .map-embed {
            margin-top: 2rem;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .map-embed iframe {
            width: 100%;
            height: 300px;
            border: none;
        }

        /* styling form */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            animation: slideDown 0.3s ease-out;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        @keyframes slideDown {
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
        <h1>Hubungi Kami</h1>
        <p style="opacity: 0.95; margin-top: 0.5rem;">Kami siap membantu menjawab pertanyaan Anda</p>
    </div>
</section>

<!-- CONTENT -->
<section class="content-section">
    <div class="container">
        <div class="contact-container">
            <!-- CONTACT INFO -->
            <div class="contact-info">
                <h2>📍 Informasi Kontak</h2>
                
                <?php
                try {
                    $contact = $pdo->query("SELECT * FROM contact WHERE id = 1")->fetch();
                    
                    if ($contact):
                ?>
                        <div class="contact-item">
                            <div class="contact-label">Alamat</div>
                            <div class="contact-value">
                                <?php echo nl2br(htmlspecialchars($contact['address'])); ?>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-label">Telepon</div>
                            <div class="contact-value">
                                <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>">
                                    📞 <?php echo htmlspecialchars($contact['phone']); ?>
                                </a>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-label">Email</div>
                            <div class="contact-value">
                                <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>">
                                    📧 <?php echo htmlspecialchars($contact['email']); ?>
                                </a>
                            </div>
                        </div>

                        <?php if (!empty($contact['map_embed'])): ?>
                            <div class="map-embed">
                                <?php echo $contact['map_embed']; ?>
                            </div>
                        <?php endif; ?>
                <?php
                    else:
                        echo '<p style="color: #95a5a6;">ℹ️ Informasi kontak belum tersedia.</p>';
                    endif;
                } catch (Exception $e) {
                    echo '<div class="alert alert-error">⚠️ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
                ?>
            </div>

            <!-- CONTACT FORM -->
            <div class="contact-form-wrapper">
                <h2>💬 Kirim Pesan</h2>
                
                <!-- SUCCESS ALERT -->
                <?php if ($form_success): ?>
                    <div class="alert alert-success">
                        <span>✅</span>
                        <div>
                            <strong>Berhasil!</strong> Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- ERROR ALERTS -->
                <?php foreach ($form_errors as $error): ?>
                    <div class="alert alert-error">
                        <span>❌</span>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    </div>
                <?php endforeach; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Nama Lengkap *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            required
                            value="<?php echo htmlspecialchars($form_data['name'] ?? ''); ?>"
                            placeholder="Masukkan nama Anda"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required
                            value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                            placeholder="nama@example.com"
                        >
                    </div>

                    <div class="form-group">
                        <label for="subject">Subjek *</label>
                        <input 
                            type="text" 
                            id="subject" 
                            name="subject" 
                            required
                            value="<?php echo htmlspecialchars($form_data['subject'] ?? ''); ?>"
                            placeholder="Topik pesan Anda"
                        >
                    </div>

                    <div class="form-group">
                        <label for="message">Pesan *</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            required
                            placeholder="Tuliskan pesan Anda di sini..."
                        ><?php echo htmlspecialchars($form_data['message'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Kirim Pesan</button>
                </form>
            </div>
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
                <h5>Kontak Langsung</h5>
                <p style="font-size: 0.9rem; margin-bottom: 0.5rem;">📧 hapisbatubara@gmail.com</p>
                <p style="font-size: 0.9rem; margin-bottom: 0.5rem;">📞 088201657263</p>
                <p style="font-size: 0.9rem;">
                    <a href="#">💬 Hubungi Kami</a>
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