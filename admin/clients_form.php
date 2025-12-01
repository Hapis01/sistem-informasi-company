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
$edit_data = null;
$action = 'create';

if (!is_dir('../uploads/clients')) {
    mkdir('../uploads/clients', 0755, true);
}

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $action = 'edit';
    try {
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_data = $stmt->fetch();
        if (!$edit_data) {
            header('Location: clients.php');
            exit;
        }
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $website = sanitize($_POST['website'] ?? '');
    
    if (empty($name)) {
        $error = 'Nama klien harus diisi';
    } else {
        try {
            $logo = null;
            
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
                $upload = upload_image($_FILES['logo'], '../uploads/clients/');
                if (!$upload['status']) {
                    $error = $upload['message'];
                } else {
                    $logo = $upload['filename'];
                    if ($action === 'edit' && !empty($edit_data['logo'])) {
                        delete_image($edit_data['logo'], '../uploads/clients/');
                    }
                }
            } elseif ($action === 'edit') {
                $logo = $edit_data['logo'];
            }
            
            if (empty($error)) {
                if ($action === 'create') {
                    $stmt = $pdo->prepare(
                        "INSERT INTO clients (name, logo, website, created_at) VALUES (?, ?, ?, NOW())"
                    );
                    $stmt->execute([$name, $logo, $website]);
                    $success = 'Klien berhasil ditambahkan';
                } else {
                    $stmt = $pdo->prepare(
                        "UPDATE clients SET name = ?, logo = ?, website = ? WHERE id = ?"
                    );
                    $stmt->execute([$name, $logo, $website, $_GET['edit']]);
                    $success = 'Klien berhasil diupdate';
                }
                header('Refresh: 2; url=clients.php');
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <title><?php echo $action === 'create' ? 'Tambah' : 'Edit'; ?> Klien - Admin</title>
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
            border-top: 4px solid #388e3c;
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 2rem;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(56, 142, 60, 0.2);
            transform: translateY(-4px);
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
            background: white;
        }

        .form-control:focus {
            border-color: #388e3c;
            box-shadow: 0 0 0 4px rgba(56, 142, 60, 0.15);
            outline: none;
            background: linear-gradient(white, white) padding-box, linear-gradient(135deg, #388e3c, #2e7d32) border-box;
        }

        .form-label {
            font-weight: 700;
            margin-bottom: 0.6rem;
            color: #2c3e50;
            letter-spacing: 0.3px;
        }

        .btn {
            border-radius: 8px;
            padding: 0.6rem 1.4rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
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
            background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(56, 142, 60, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2e7d32 0%, #256029 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(56, 142, 60, 0.4);
        }

        .image-preview {
            max-width: 200px;
            max-height: 200px;
            object-fit: contain;
            border-radius: 12px;
            margin-top: 1rem;
            border: 3px solid #388e3c;
            padding: 8px;
            background: linear-gradient(135deg, #ecf0f1 0%, #d5dbdb 100%);
            box-shadow: 0 4px 20px rgba(56, 142, 60, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .image-preview:hover {
            transform: scale(1.05) rotate(-2deg);
            box-shadow: 0 6px 30px rgba(56, 142, 60, 0.3);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
            animation: slideInDown 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .alert {
            border: none;
            border-radius: 10px;
            border-left: 4px solid;
            animation: slideInDown 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .alert-danger {
            border-left-color: #e74c3c;
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(192, 57, 43, 0.05));
        }

        .alert-success {
            border-left-color: #26c281;
            background: linear-gradient(135deg, rgba(38, 194, 129, 0.1), rgba(26, 188, 156, 0.05));
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1); text-align: center; color: white;">
        <h4 style="margin: 0; font-weight: 700;">MI Admin</h4>
    </div>
    <div class="sidebar-nav">
        <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="categories.php"><i class="bi bi-list"></i> Kategori Artikel</a>
        <a href="articles.php"><i class="bi bi-newspaper"></i> Artikel</a>
        <a href="gallery.php"><i class="bi bi-images"></i> Gallery</a>
        <a href="events.php"><i class="bi bi-calendar-event"></i> Event</a>
        <a href="clients.php" class="active"><i class="bi bi-briefcase"></i> Klien/Mitra</a>
        <a href="profile.php"><i class="bi bi-person-circle"></i> Profile Prodi</a>
        <a href="contact.php"><i class="bi bi-telephone"></i> Kontak</a>
        <a href="messages.php"><i class="bi bi-chat-dots"></i> Pesan Masuk<?php if ($unread_messages > 0): ?><span style="display: inline-block; background: #ff6b6b; color: white; padding: 2px 6px; border-radius: 12px; font-size: 0.75rem; margin-left: 0.5rem;"><?php echo $unread_messages; ?></span><?php endif; ?></a>
        <a href="users.php"><i class="bi bi-people"></i> Kelola User</a>
        <hr style="border-color: rgba(255, 255, 255, 0.1);">
        <a href="logout.php" style="color: #ff6b6b;"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <h1 class="page-title"><?php echo $action === 'create' ? 'Tambah Klien Baru' : 'Edit Klien'; ?></h1>
    <p style="color: #7f8c8d; margin-bottom: 2rem;">Isi form dibawah untuk <?php echo $action === 'create' ? 'menambah' : 'mengubah'; ?> klien</p>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Sukses!</strong> <?php echo $success; ?> Redirecting...
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="card">
            <div class="card-header bg-light" style="padding: 1.5rem;">
                <h5 style="margin: 0; color: #2c3e50;">Informasi Klien</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Klien/Mitra *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo $action === 'edit' ? htmlspecialchars($edit_data['name']) : ''; ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" class="form-control" id="website" name="website" 
                                   value="<?php echo $action === 'edit' ? htmlspecialchars($edit_data['website']) : ''; ?>"
                                   placeholder="https://example.com">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="logo" class="form-label">Logo/Gambar</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            <small class="text-muted">Max 5MB. Format: JPG, PNG, WebP</small>
                            
                            <?php if ($action === 'edit' && !empty($edit_data['logo'])): ?>
                                <div style="margin-top: 0.5rem;">
                                    <strong>Logo saat ini:</strong>
                                    <img src="../uploads/clients/<?php echo htmlspecialchars($edit_data['logo']); ?>" 
                                         alt="<?php echo htmlspecialchars($edit_data['name']); ?>" 
                                         class="image-preview">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <?php echo $action === 'create' ? 'Tambah Klien' : 'Update Klien'; ?>
            </button>
            <a href="clients.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>