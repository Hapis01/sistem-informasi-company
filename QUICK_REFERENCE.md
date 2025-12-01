# 🚀 QUICK REFERENCE GUIDE

## File-file Penting

### 1. `install.sql` - Database Setup

**Fungsi:** Setup database lengkap dengan sekali perintah

```bash
mysql -u root -p < install.sql
```

**Isi:**

- Membuat database `jwd_company`
- Membuat 9 tables (users, categories, articles, gallery, events, clients, profile, contact, contacts_messages)
- Insert default admin user
- Insert default categories
- Setup indexes & foreign keys

---

### 2. `SYSTEM_FLOW.md` - Dokumentasi Teknis ⭐

**Fungsi:** Dokumentasi lengkap alur sistem (1000+ lines)
**Isi:**

- Arsitektur sistem MVC-style
- Database schema dengan diagram
- File dependencies map
- Data flow untuk setiap fitur
- Query patterns
- Authentication & authorization
- URL routing
- File upload system

**BACA INI jika ingin memahami sistem secara mendalam!**

---

### 3. `README.md` - User Guide

**Fungsi:** Setup instructions & usage guide
**Isi:**

- Installation steps
- Configuration
- Feature overview
- Troubleshooting
- FAQ

---

### 4. `SYSTEM_CLEANUP.md` - Cleanup Summary

**Fungsi:** Summary dari cleanup proses
**Isi:**

- Files yang dihapus & alasannya
- Key insights
- File dependencies
- Recommendations

---

### 5. `ANALYSIS_SUMMARY.md` - Visual Summary ⭐

**Fungsi:** Overview dari keseluruhan sistem
**Isi:**

- Visual struktur folder
- Database schema
- Code quality metrics
- Next steps

---

## Database Setup Cepat

```bash
# 1. Install database
mysql -u root -p < install.sql

# 2. Verify (optional)
mysql -u root -p jwd_company
SHOW TABLES;
SELECT * FROM users;
```

---

## Admin Login

**URL:** `http://localhost/jwdtugas/admin/login.php`

| Field    | Value                |
| -------- | -------------------- |
| Email    | `admin@polmed.ac.id` |
| Password | `password123`        |

⚠️ **PENTING:** Ganti password setelah login pertama kali!

---

## 9 Database Tables

```
┌─────────────────────────────────────────┐
│ USERS (Admin accounts)                  │
├─────────────────────────────────────────┤
│ - id, name, email, password, role       │
│ - Links to: articles                    │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ CATEGORIES (Article categories)         │
├─────────────────────────────────────────┤
│ - id, name, slug                        │
│ - Links to: articles                    │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ ARTICLES (Blog posts)                   │
├─────────────────────────────────────────┤
│ - id, title, slug, excerpt, content     │
│ - category_id (FK), user_id (FK)        │
│ - image, created_at, updated_at         │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ GALLERY (Photos)                        │
├─────────────────────────────────────────┤
│ - id, title, filename, caption          │
│ - uploaded_at                           │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ EVENTS (Events & Acara)                 │
├─────────────────────────────────────────┤
│ - id, title, slug, description          │
│ - event_date, image                     │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ CLIENTS (Partners)                      │
├─────────────────────────────────────────┤
│ - id, name, website, logo               │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ PROFILE (Company info - single row)     │
├─────────────────────────────────────────┤
│ - id=1, about, history, vision, mission │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ CONTACT (Contact info - single row)     │
├─────────────────────────────────────────┤
│ - id=1, address, phone, email           │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ CONTACTS_MESSAGES (Form submissions)    │
├─────────────────────────────────────────┤
│ - id, name, email, subject, message     │
│ - is_read, created_at                   │
└─────────────────────────────────────────┘
```

---

## Admin Panel Structure

```
admin/login.php
    ↓ (login successful)
    ↓
admin/index.php (DASHBOARD)
├── categories.php (CRUD)
├── articles.php (LIST) → article_form.php (CREATE/EDIT)
├── gallery.php (LIST) → gallery_form.php (UPLOAD/EDIT)
├── events.php (LIST) → event_form.php (CREATE/EDIT)
├── clients.php (LIST) → clients_form.php (CREATE/EDIT)
├── profile.php (EDIT SINGLE)
├── contact.php (EDIT SINGLE)
├── messages.php (VIEW)
├── users.php (MANAGE)
└── logout.php
```

---

## Frontend Pages

```
index.php (HOMEPAGE)
├── pages/about.php
├── pages/visi_misi.php
├── pages/programs.php
├── pages/artikel_list.php
├── pages/artikel_detail.php?id=X
├── pages/events.php
├── pages/event_detail.php?id=X
├── pages/gallery.php
├── pages/clients.php
└── pages/contact.php
```

---

## Key Functions (includes/functions.php)

```php
// Upload image with validation
upload_image($file, $target_dir)

// Generate URL-safe slug
generate_slug($text)

// Sanitize input (prevent XSS)
sanitize($input)

// Format date untuk display
format_date($date)

// Truncate long text
truncate($text, $length)
```

---

## Common Queries

### Get all articles with author

```php
$stmt = $pdo->query("
    SELECT a.*, c.name as category, u.name as author
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
");
$articles = $stmt->fetchAll();
```

### Get single article

```php
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();
```

### Count unread messages

```php
$stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts_messages WHERE is_read = 0");
$unread = $stmt->fetch()['count'];
```

### Get single profile

```php
$stmt = $pdo->query("SELECT * FROM profile WHERE id = 1");
$profile = $stmt->fetch();
```

---

## File Dependencies

```
✓ ALL PAGES require:
├── config/database.php (PDO connection)
└── includes/functions.php (helper functions)

✓ FRONTEND PAGES include:
├── header.php (navbar + categories query)
└── footer.php (static footer)

✓ ADMIN PAGES need:
└── Sidebar dengan category menu

✓ FORM PAGES use:
└── includes/functions.php::upload_image()
```

---

## Folder Structure

```
jwdtugas/
├── admin/ (15 pages)
├── assets/ (CSS, JS, images)
├── config/ (database.php)
├── includes/ (functions, navbar, auth)
├── pages/ (11 frontend pages)
├── uploads/ (user files)
│   ├── articles/
│   ├── events/
│   ├── gallery/
│   └── clients/
├── css/ (styles)
├── js/ (scripts)
└── Root files:
    ├── index.php
    ├── header.php
    ├── footer.php
    ├── page-template.php (reference)
    ├── install.sql (database)
    └── *.md (documentation)
```

---

## Common Tasks

### Add New Article

1. Login → admin/index.php
2. Klik "Artikel" di sidebar
3. Klik "Tambah Artikel Baru"
4. Fill form → Submit
5. Success! Data auto-insert ke database

### Edit Profile Prodi

1. Login → admin/index.php
2. Klik "Profile Prodi" di sidebar
3. Edit text → Submit
4. Changes visible di pages/about.php, visi_misi.php, programs.php

### View Contact Messages

1. Login → admin/index.php
2. Klik "Pesan Masuk" di sidebar
3. Click message → View detail di modal
4. Mark as read/unread
5. Delete jika perlu

### Add New User Admin

1. Login → admin/index.php
2. Klik "Kelola User" di sidebar
3. Fill form (name, email, password, role)
4. Submit
5. New user bisa login dengan credentials tersebut

---

## Security Best Practices

✅ Implemented:

- PDO prepared statements (prevent SQL injection)
- Password hashing with bcrypt
- Input sanitization
- Session validation
- File upload validation

⚠️ TODO (recommended):

- CSRF tokens
- Rate limiting
- HTTPS enforcement
- Regular backups
- Security headers

---

## Troubleshooting

**404 Not Found:**

- Check DocumentRoot di virtual host
- Ensure .htaccess exists (if using mod_rewrite)
- Verify mod_rewrite enabled: `a2enmod rewrite`

**Database Connection Error:**

- Check MySQL running: `sudo systemctl status mysql`
- Verify credentials di config/database.php
- Check database exists: `mysql -u root -p -e "SHOW DATABASES;"`

**Upload Fails:**

- Check folder permissions: `chmod 755 uploads/*`
- Check upload_max_filesize di php.ini
- Verify file type is allowed

**Admin Login Fails:**

- Verify database seeded correctly: `mysql -u root -p jwd_company < install.sql`
- Check user exists: `SELECT * FROM users WHERE email = 'admin@polmed.ac.id';`

---

## Resources

📖 **Documentation Files:**

- `README.md` - Setup & usage
- `SYSTEM_FLOW.md` - System analysis (DETAILED!)
- `SYSTEM_CLEANUP.md` - Cleanup summary
- `ANALYSIS_SUMMARY.md` - Visual summary

💻 **Code Files:**

- All files well-commented
- Consistent naming conventions
- Modular function structure

🔗 **Technologies:**

- PHP 7.4+
- MySQL/MariaDB
- Bootstrap 5.3.8
- PDO database

---

## Contact & Support

👤 **Author:** Hafiz Batubara
📧 **Email:** hapisbatubara@gmail.com
📅 **Updated:** 2024-12-01

🚀 **Ready for Production!**
