<?php
session_start();
require_once "../config/database.php";
require_once "../includes/functions.php";

// cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// handle mark as read/unread
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        
        if ($_POST['action'] === 'toggle_read') {
            try {
                // ambil status sekarang
                $stmt = $pdo->prepare("SELECT is_read FROM contacts_messages WHERE id = ?");
                $stmt->execute([$id]);
                $message = $stmt->fetch();
                
                if ($message) {
                    $new_status = $message['is_read'] ? 0 : 1;
                    $stmt = $pdo->prepare("UPDATE contacts_messages SET is_read = ? WHERE id = ?");
                    $stmt->execute([$new_status, $id]);
                    header('Location: messages.php');
                    exit;
                }
            } catch (Exception $e) {
                $error = "Error: " . $e->getMessage();
            }
        } elseif ($_POST['action'] === 'delete') {
            try {
                $stmt = $pdo->prepare("DELETE FROM contacts_messages WHERE id = ?");
                $stmt->execute([$id]);
                header('Location: messages.php');
                exit;
            } catch (Exception $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    }
}

// ambil semua pesan
try {
    $stmt = $pdo->query("SELECT * FROM contacts_messages ORDER BY is_read ASC, created_at DESC");
    $messages = $stmt->fetchAll();
    
    // hitung pesan belum dibaca
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts_messages WHERE is_read = 0");
    $unread_count = $stmt->fetch()['count'];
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
    <title>Pesan Masuk - Admin MI Politeknik</title>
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

        /* navbar styling */
        .navbar-admin {
            background: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border-bottom: 3px solid #d32f2f;
        }

        .navbar-admin h2 {
            margin: 0;
            color: #2c3e50;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .navbar-admin-right {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .navbar-admin a {
            padding: 0.6rem 1.2rem;
            background: linear-gradient(135deg, #d32f2f 0%, #c62828 100%);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .navbar-admin a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(211, 47, 47, 0.3);
        }

        /* header halaman */
        .page-header {
            background: linear-gradient(135deg, #d32f2f 0%, #c62828 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(211, 47, 47, 0.2);
        }

        .page-header h1 {
            margin: 0 0 0.5rem 0;
            font-size: 2rem;
            font-weight: 800;
        }

        .page-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 1rem;
        }

        /* styling list pesan */
        .messages-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .message-item {
            padding: 1.5rem;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .message-item:hover {
            background: #f8f9fa;
            padding-left: 2rem;
        }

        .message-item:last-child {
            border-bottom: none;
        }

        .message-item.unread {
            background: rgba(211, 47, 47, 0.05);
            border-left: 4px solid #d32f2f;
            font-weight: 600;
        }

        .message-item.read {
            opacity: 0.85;
        }

        .message-checkbox {
            flex-shrink: 0;
            margin-top: 4px;
        }

        .message-content {
            flex: 1;
            min-width: 0;
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .message-from {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .message-name {
            font-weight: 700;
            color: #2c3e50;
            font-size: 1.1rem;
        }

        .message-email {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .message-time {
            color: #95a5a6;
            font-size: 0.85rem;
        }

        .message-subject {
            color: #2c3e50;
            font-weight: 700;
            margin: 0.5rem 0;
            font-size: 1rem;
        }

        .message-preview {
            color: #7f8c8d;
            font-size: 0.95rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .message-actions {
            flex-shrink: 0;
            display: flex;
            gap: 0.5rem;
        }

        .message-actions form {
            display: inline;
        }

        .message-actions button {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-toggle {
            background: #3498db;
            color: white;
        }

        .btn-toggle:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .btn-view {
            background: #27ae60;
            color: white;
        }

        .btn-view:hover {
            background: #229954;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        /* tampilan kosong */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #95a5a6;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* bar statistik */
        .stats-bar {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .stat-box {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            flex: 1;
            min-width: 200px;
        }

        .stat-box h3 {
            margin: 0 0 0.5rem 0;
            color: #7f8c8d;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-box .count {
            font-size: 2.5rem;
            font-weight: 800;
            color: #d32f2f;
            margin: 0;
        }

        .stat-box.unread {
            border-left: 4px solid #d32f2f;
        }

        .stat-box.total {
            border-left: 4px solid #2c3e50;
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
            <a href="gallery.php"><i class="bi bi-images"></i> Gallery</a>
            <a href="events.php"><i class="bi bi-calendar-event"></i> Event</a>
            <a href="clients.php"><i class="bi bi-briefcase"></i> Klien/Mitra</a>
            <a href="profile.php"><i class="bi bi-person-circle"></i> Profile Prodi</a>
            <a href="contact.php"><i class="bi bi-telephone"></i> Kontak</a>
            <a href="messages.php" class="active"><i class="bi bi-chat-dots"></i> Pesan Masuk<?php if ($unread_count > 0): ?><span style="display: inline-block; background: #ff6b6b; color: white; padding: 2px 6px; border-radius: 12px; font-size: 0.75rem; margin-left: 0.5rem;"><?php echo $unread_count; ?></span><?php endif; ?></a>
            <a href="users.php"><i class="bi bi-people"></i> Kelola User</a>
            <hr style="border-color: rgba(255, 255, 255, 0.1);">
            <a href="logout.php" style="color: #ff6b6b;"><i class="bi bi-box-arrow-left"></i> Logout</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 class="page-title">Kelola Pesan Masuk</h1>
                <p style="color: #7f8c8d; margin: 0;">Lihat dan kelola pesan dari pengunjung website</p>
            </div>
        </div>

        <!-- STATS BAR -->
        <div class="stats-bar">
            <div class="stat-box total">
                <h3>Total Pesan</h3>
                <p class="count"><?php echo count($messages); ?></p>
            </div>
            <div class="stat-box unread">
                <h3>Pesan Belum Dibaca</h3>
                <p class="count"><?php echo $unread_count; ?></p>
            </div>
        </div>

        <!-- MESSAGES LIST -->
        <div class="messages-container">
            <?php if ($messages): ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="message-item <?php echo $msg['is_read'] ? 'read' : 'unread'; ?>">
                        <div class="message-content">
                            <div class="message-header">
                                <div class="message-from">
                                    <span class="message-name"><?php echo htmlspecialchars($msg['name']); ?></span>
                                    <span class="message-email"><?php echo htmlspecialchars($msg['email']); ?></span>
                                </div>
                                <span class="message-time"><?php echo time_ago($msg['created_at']); ?></span>
                            </div>
                            <div class="message-subject">📌 <?php echo htmlspecialchars($msg['subject']); ?></div>
                            <div class="message-preview"><?php echo htmlspecialchars(substr($msg['message'], 0, 150)); ?>...</div>
                        </div>
                        <div class="message-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                <input type="hidden" name="action" value="toggle_read">
                                <button type="submit" class="btn-toggle">
                                    <?php echo $msg['is_read'] ? '✓ Tandai Belum Dibaca' : '⭐ Tandai Sudah Dibaca'; ?>
                                </button>
                            </form>
                            <button class="btn-view" onclick="viewMessage(<?php echo $msg['id']; ?>)">👁️ Lihat</button>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus pesan ini?')">🗑️ Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p style="font-size: 3rem; margin: 0;">💬</p>
                    <h3>Belum Ada Pesan</h3>
                    <p>Semua pesan masuk akan ditampilkan di sini</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- MODAL VIEW MESSAGE -->
    <div id="messageModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 12px; padding: 2rem; max-width: 600px; width: 90%; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 id="modalTitle" style="margin: 0; color: #2c3e50;">Pesan Lengkap</h2>
                <button onclick="closeMessage()" style="background: none; border: none; font-size: 2rem; cursor: pointer; color: #7f8c8d;">×</button>
            </div>
            <div id="modalContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewMessage(id) {
            // ambil data pesan dan tampilkan di modal
            const messages = <?php echo json_encode($messages); ?>;
            const message = messages.find(m => m.id == id);
            
            if (message) {
                document.getElementById('modalTitle').textContent = message.subject;
                document.getElementById('modalContent').innerHTML = `
                    <div style="margin-bottom: 1.5rem;">
                        <div style="margin-bottom: 1rem;">
                            <strong style="color: #2c3e50;">Dari:</strong><br>
                            <span>${escapeHtml(message.name)}</span><br>
                            <small style="color: #7f8c8d;">${escapeHtml(message.email)}</small>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <strong style="color: #2c3e50;">Waktu:</strong><br>
                            <small style="color: #7f8c8d;">${message.created_at}</small>
                        </div>
                        <div style="margin-bottom: 1.5rem;">
                            <strong style="color: #2c3e50;">Pesan:</strong>
                            <div style="background: #f8f9fa; padding: 1rem; border-radius: 6px; margin-top: 0.5rem; border-left: 4px solid #d32f2f; white-space: pre-wrap; word-wrap: break-word;">
                                ${escapeHtml(message.message)}
                            </div>
                        </div>
                    </div>
                `;
                document.getElementById('messageModal').style.display = 'flex';
            }
        }

        function closeMessage() {
            document.getElementById('messageModal').style.display = 'none';
        }

        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        // tutup modal pas klik di luar
        document.getElementById('messageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMessage();
            }
        });
    </script>
</body>
</html>
