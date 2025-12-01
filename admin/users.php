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
$users = [];

// handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    if ($_GET['delete'] == $_SESSION['user_id']) {
        $error = 'Anda tidak bisa menghapus akun Anda sendiri';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'User berhasil dihapus';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

// ambil semua user
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch (Exception $e) {
    $error = 'Error: ' . $e->getMessage();
}

// handle tambah user baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? 'editor';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Semua field harus diisi';
    } elseif ($password !== $password_confirm) {
        $error = 'Password tidak cocok';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } else {
        try {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())"
            );
            $stmt->execute([$name, $email, $hashed, $role]);
            $success = 'User berhasil ditambahkan';
            
            // reload data users
            $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
            $users = $stmt->fetchAll();
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $error = 'Email sudah terdaftar';
            } else {
                $error = 'Error: ' . $e->getMessage();
            }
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
    <title>Kelola User Admin - Admin</title>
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
            border-top: 4px solid #5c6bc0;
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 2rem;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(92, 107, 192, 0.2);
            transform: translateY(-4px);
        }

        .card-header {
            background: linear-gradient(135deg, #5c6bc0 0%, #4540b1 100%) !important;
            color: white !important;
            border-radius: 12px 12px 0 0;
        }

        .card-header h5 {
            color: white !important;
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
            border-color: #5c6bc0;
            box-shadow: 0 0 0 4px rgba(92, 107, 192, 0.15);
            outline: none;
        }

        .form-label {
            font-weight: 700;
            margin-bottom: 0.6rem;
            color: #2c3e50;
            letter-spacing: 0.3px;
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
            background: linear-gradient(135deg, #5c6bc0 0%, #4540b1 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(92, 107, 192, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4540b1 0%, #3c3fa2 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(92, 107, 192, 0.4);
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

        .btn-warning {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
            color: white;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #d68910 0%, #d35400 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(243, 156, 18, 0.4);
            color: white;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .table thead {
            background: linear-gradient(135deg, #5c6bc0 0%, #4540b1 100%);
            color: white;
        }

        .table thead th {
            border: none;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) backwards;
        }

        .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
        .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
        .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
        .table tbody tr:nth-child(n+4) { animation-delay: 0.4s; }

        .table tbody tr:hover {
            background: linear-gradient(90deg, #ede7f6, #e1bee7);
            box-shadow: inset 4px 0 0 #5c6bc0;
            transform: scale(1.01);
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
        }

        .badge {
            padding: 0.5rem 0.9rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
        <a href="clients.php"><i class="bi bi-briefcase"></i> Klien/Mitra</a>
        <a href="profile.php"><i class="bi bi-person-circle"></i> Profile Prodi</a>
        <a href="contact.php"><i class="bi bi-telephone"></i> Kontak</a>
        <a href="messages.php"><i class="bi bi-chat-dots"></i> Pesan Masuk<?php if ($unread_messages > 0): ?><span style="display: inline-block; background: #ff6b6b; color: white; padding: 2px 6px; border-radius: 12px; font-size: 0.75rem; margin-left: 0.5rem;"><?php echo $unread_messages; ?></span><?php endif; ?></a>
        <a href="users.php" class="active"><i class="bi bi-people"></i> Kelola User</a>
        <hr style="border-color: rgba(255, 255, 255, 0.1);">
        <a href="logout.php" style="color: #ff6b6b;"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <h1 class="page-title">Kelola User Admin</h1>
    <p style="color: #7f8c8d; margin-bottom: 2rem;">Tambah, edit, atau hapus user admin</p>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Sukses!</strong> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH USER -->
    <div class="card">
        <div class="card-header bg-light" style="padding: 1.5rem;">
            <h5 style="margin: 0; color: #2c3e50;">Tambah User Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-control" id="role" name="role">
                        <option value="editor">Editor</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Tambah User</button>
            </form>
        </div>
    </div>

    <!-- TABEL USER -->
    <div class="card">
        <div class="card-header bg-light" style="padding: 1.5rem;">
            <h5 style="margin: 0; color: #2c3e50;">Daftar User (<?php echo count($users); ?>)</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #ecf0f1;">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users): ?>
                        <?php foreach ($users as $index => $user): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="badge <?php echo $user['role'] === 'admin' ? 'bg-danger' : 'bg-info'; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo format_date($user['created_at']); ?></td>
                                <td>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                    <?php else: ?>
                                        <span style="color: #95a5a6; font-size: 0.85rem;">(Akun Anda)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: #95a5a6;">
                                Belum ada user
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>