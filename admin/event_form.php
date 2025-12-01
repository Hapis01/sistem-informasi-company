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

if (!is_dir('../uploads/events')) {
    mkdir('../uploads/events', 0755, true);
}

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $action = 'edit';
    try {
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_data = $stmt->fetch();
        if (!$edit_data) {
            header('Location: events.php');
            exit;
        }
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = $_POST['description'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    
    if (empty($title) || empty($event_date)) {
        $error = 'Judul dan tanggal harus diisi';
    } else {
        try {
            $image = null;
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = upload_image($_FILES['image'], '../uploads/events/');
                if (!$upload['status']) {
                    $error = $upload['message'];
                } else {
                    $image = $upload['filename'];
                    if ($action === 'edit' && !empty($edit_data['image'])) {
                        delete_image($edit_data['image'], '../uploads/events/');
                    }
                }
            } elseif ($action === 'edit') {
                $image = $edit_data['image'];
            }
            
            if (empty($error)) {
                if ($action === 'create') {
                    $stmt = $pdo->prepare(
                        "INSERT INTO events (title, description, event_date, image, created_at) VALUES (?, ?, ?, ?, NOW())"
                    );
                    $stmt->execute([$title, $description, $event_date, $image]);
                    $success = 'Event berhasil dibuat';
                } else {
                    $stmt = $pdo->prepare(
                        "UPDATE events SET title = ?, description = ?, event_date = ?, image = ? WHERE id = ?"
                    );
                    $stmt->execute([$title, $description, $event_date, $image, $_GET['edit']]);
                    $success = 'Event berhasil diupdate';
                }
                header('Refresh: 2; url=events.php');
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
    <title><?php echo $action === 'create' ? 'Buat' : 'Edit'; ?> Event - Admin</title>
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
            border-top: 4px solid #f57c00;
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 2rem;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(245, 124, 0, 0.2);
            transform: translateY(-4px);
        }

        .card-header {
            background: linear-gradient(135deg, #f57c00 0%, #e65100 100%) !important;
            color: white !important;
            border-radius: 12px 12px 0 0;
        }

        .card-header h5 {
            color: white !important;
        }

        .form-control, textarea {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
            background: white;
        }

        .form-control:focus, textarea:focus {
            border-color: #f57c00;
            box-shadow: 0 0 0 4px rgba(245, 124, 0, 0.15);
            outline: none;
            background: linear-gradient(white, white) padding-box, linear-gradient(135deg, #f57c00, #e65100) border-box;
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
            background: linear-gradient(135deg, #f57c00 0%, #e65100 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 124, 0, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #e67300 0%, #d64800 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(245, 124, 0, 0.4);
        }

        .image-preview {
            max-width: 250px;
            max-height: 250px;
            border-radius: 12px;
            margin-top: 1rem;
            border: 3px solid #f57c00;
            padding: 8px;
            box-shadow: 0 4px 20px rgba(245, 124, 0, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .image-preview:hover {
            transform: scale(1.05) rotate(-2deg);
            box-shadow: 0 6px 30px rgba(245, 124, 0, 0.3);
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
        <a href="events.php" class="active"><i class="bi bi-calendar-event"></i> Event</a>
        <a href="clients.php"><i class="bi bi-briefcase"></i> Klien/Mitra</a>
        <a href="profile.php"><i class="bi bi-person-circle"></i> Profile Prodi</a>
        <a href="contact.php"><i class="bi bi-telephone"></i> Kontak</a>
        <a href="messages.php"><i class="bi bi-chat-dots"></i> Pesan Masuk<?php if ($unread_messages > 0): ?><span style="display: inline-block; background: #ff6b6b; color: white; padding: 2px 6px; border-radius: 12px; font-size: 0.75rem; margin-left: 0.5rem;"><?php echo $unread_messages; ?></span><?php endif; ?></a>
        <a href="users.php"><i class="bi bi-people"></i> Kelola User</a>
        <hr style="border-color: rgba(255, 255, 255, 0.1);">
        <a href="logout.php" style="color: #ff6b6b;"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <h1 class="page-title"><?php echo $action === 'create' ? 'Buat Event Baru' : 'Edit Event'; ?></h1>
    <p style="color: #7f8c8d; margin-bottom: 2rem;">Isi form dibawah untuk <?php echo $action === 'create' ? 'membuat' : 'mengubah'; ?> event</p>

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
                <h5 style="margin: 0; color: #2c3e50;">Informasi Event</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Event *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo $action === 'edit' ? htmlspecialchars($edit_data['title']) : ''; ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi Event</label>
                            <textarea class="form-control" id="description" name="description" rows="5"><?php echo $action === 'edit' ? htmlspecialchars($edit_data['description']) : ''; ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="event_date" class="form-label">Tanggal Event *</label>
                            <input type="date" class="form-control" id="event_date" name="event_date" 
                                   value="<?php echo $action === 'edit' ? $edit_data['event_date'] : ''; ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar Event</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="text-muted">Max 5MB</small>
                            
                            <?php if ($action === 'edit' && !empty($edit_data['image'])): ?>
                                <img src="../uploads/events/<?php echo htmlspecialchars($edit_data['image']); ?>" 
                                     class="image-preview">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <?php echo $action === 'create' ? 'Buat Event' : 'Update Event'; ?>
            </button>
            <a href="events.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>