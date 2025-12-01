<?php
// fungsi-fungsi bantuan buat upload, slug, sanitasi, dll

/**
 * Generate slug dari text
 */
function generate_slug($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

/**
 * Upload gambar dengan validasi MIME type dan size
 */
function upload_image($file, $target_dir = 'uploads/') {
    // buat folder kalo belum ada
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    // cek error
    if ($file['error'] !== 0) {
        return ['status' => false, 'message' => 'File upload error'];
    }
    
    // cek ukuran file
    if ($file['size'] > $max_size) {
        return ['status' => false, 'message' => 'File terlalu besar (max 5MB)'];
    }
    
    // cek tipe file
    if (!in_array($file['type'], $allowed_types)) {
        return ['status' => false, 'message' => 'Tipe file tidak didukung (jpg, png, webp)'];
    }
    
    // cek extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed_ext)) {
        return ['status' => false, 'message' => 'Ekstensi file tidak valid'];
    }
    
    // generate nama file yang unik
    $newname = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    $filepath = $target_dir . $newname;
    
    // pindahin file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['status' => true, 'filename' => $newname, 'path' => $filepath];
    }
    
    return ['status' => false, 'message' => 'Gagal memindahkan file'];
}

/**
 * Hapus file gambar
 */
function delete_image($filename, $target_dir = 'uploads/') {
    $filepath = $target_dir . $filename;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return true;
}

/**
 * Sanitasi input text untuk mencegah XSS
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

/**
 * Format tanggal Indonesia
 */
function format_date($date) {
    $months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $date = strtotime($date);
    return date('d', $date) . ' ' . $months[date('n', $date) - 1] . ' ' . date('Y', $date);
}

/**
 * Format waktu yang lalu (e.g., "2 hari lalu")
 */
function time_ago($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'baru saja';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' menit lalu';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' jam lalu';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' hari lalu';
    } else {
        return format_date($datetime);
    }
}

/**
 * Get kategori select options
 */
function get_category_options($pdo, $selected = null) {
    try {
        $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
        $categories = $stmt->fetchAll();
        
        $options = '<option value="">-- Pilih Kategori --</option>';
        foreach ($categories as $cat) {
            $selected_attr = ($selected == $cat['id']) ? 'selected' : '';
            $options .= '<option value="' . $cat['id'] . '" ' . $selected_attr . '>' . htmlspecialchars($cat['name']) . '</option>';
        }
        return $options;
    } catch (Exception $e) {
        return '<option value="">-- Error loading categories --</option>';
    }
}

/**
 * Truncate text
 */
function truncate($text, $length = 150) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

/**
 * Pagination helper
 */
function get_pagination_info($page, $total_items, $items_per_page) {
    $total_pages = ceil($total_items / $items_per_page);
    $offset = ($page - 1) * $items_per_page;
    
    return [
        'page' => $page,
        'total_pages' => $total_pages,
        'offset' => $offset,
        'limit' => $items_per_page
    ];
}
?>