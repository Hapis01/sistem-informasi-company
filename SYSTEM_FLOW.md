# ANALISIS ALUR SISTEM - Prodi Manajemen Informatika

## 🏗️ Arsitektur Sistem

Sistem ini menggunakan arsitektur **MVC-style dengan modular structure**:

```
Frontend (Public) → Database
         ↓
Admin Panel → Authentication → Database
         ↓
File Uploads → Storage System
```

## 📊 Alur Data & Hubungan Antar File

### 1. **ENTRY POINT**

- **`index.php`** (Homepage)
- **`admin/login.php`** (Admin Login)
  - Requires: `config/database.php`, `includes/functions.php`

### 2. **CONFIGURATION & AUTHENTICATION LAYER**

```
config/database.php
    ├── Koneksi PDO ke MySQL
    └── Used by: Semua files yang memerlukan database

includes/functions.php
    ├── upload_image() - Upload file
    ├── generate_slug() - Buat URL slug
    ├── sanitize() - Input sanitasi
    ├── format_date() - Format tanggal
    └── Used by: Admin pages & frontend pages

includes/navbar.php
    ├── Dynamic navbar dengan kategori
    └── Used by: header.php, semua frontend pages

includes/auth_check.php (Optional)
    ├── Session validation
    └── Used by: Admin pages yang memerlukan auth
```

### 3. **DATABASE SCHEMA (9 TABLES)**

```
users
├── Relasi dengan articles (1:N)
└── Login authentication

categories (Kategori Artikel)
├── Relasi dengan articles (1:N)
└── Dropdown di navbar & artikel_list

articles (Artikel/Blog)
├── FK → categories (category_id)
├── FK → users (user_id)
└── Ditampilkan di: artikel_list.php, artikel_detail.php, homepage

gallery (Foto)
├── Standalone (no FK)
└── Ditampilkan di: gallery.php, admin

events (Event & Acara)
├── Standalone (no FK)
└── Ditampilkan di: events.php, event_detail.php, homepage

clients (Klien/Mitra)
├── Standalone (no FK)
└── Ditampilkan di: clients.php, homepage

profile (Info Prodi)
├── Single row (id=1)
├── Admin edit di: admin/profile.php
└── Display di: about.php, visi_misi.php, programs.php

contact (Info Kontak)
├── Single row (id=1)
├── Admin edit di: admin/contact.php
└── Display di: footer, contact.php

contacts_messages (Pesan dari Form)
├── Standalone (user submissions)
├── Display di: admin/messages.php
└── Badge count di: sidebar admin
```

### 4. **ADMIN PANEL FLOW (15 Pages)**

```
admin/login.php
    ↓ (Login berhasil → $_SESSION['user_id'])
    ↓
admin/index.php (Dashboard)
    ├── 5 stat cards (Articles, Gallery, Events, Clients, Messages)
    ├── Recent articles & messages
    └── Sidebar dengan menu ke:
        ├── admin/categories.php (CRUD kategori)
        ├── admin/articles.php (CRUD artikel)
        │   └── admin/article_form.php (Create/Edit)
        ├── admin/gallery.php (CRUD galeri)
        │   └── admin/gallery_form.php (Create/Edit)
        ├── admin/events.php (CRUD event)
        │   └── admin/event_form.php (Create/Edit)
        ├── admin/clients.php (CRUD klien)
        │   └── admin/clients_form.php (Create/Edit)
        ├── admin/profile.php (Edit single profile)
        ├── admin/contact.php (Edit single contact)
        ├── admin/messages.php (View pesan masuk)
        ├── admin/users.php (Manage user admin)
        └── admin/logout.php (Logout)
```

### 5. **FRONTEND PAGES FLOW (11 Pages + Homepage)**

```
index.php (Homepage)
    ├── Hero slider
    ├── Statistics
    ├── Recent articles (from database)
    ├── Quick links
    └── Footer

header.php → Included in:
    ├── index.php
    ├── pages/about.php
    ├── pages/visi_misi.php
    ├── pages/programs.php
    ├── pages/artikel_list.php
    ├── pages/artikel_detail.php
    ├── pages/events.php
    ├── pages/event_detail.php
    ├── pages/gallery.php
    ├── pages/clients.php
    └── pages/contact.php

footer.php → Included in all pages

pages/about.php
    └── Static content + Navbar + Footer

pages/visi_misi.php
    ├── Ambil data dari database (profile table)
    └── Display visi & misi

pages/programs.php
    └── Static content

pages/artikel_list.php
    ├── Query categories (untuk filter dropdown)
    ├── Query articles (dengan pagination)
    └── Filter by category (if ?cat=id)

pages/artikel_detail.php
    ├── Query article by ID
    ├── Query related articles
    └── Display full content

pages/events.php
    ├── Query semua events
    └── Display in grid

pages/event_detail.php
    ├── Query event by ID
    ├── Query related events
    └── Display full content

pages/gallery.php
    ├── Query semua gallery
    └── Display with lightbox

pages/clients.php
    ├── Query semua clients
    └── Display in grid

pages/contact.php
    ├── Display info dari contact table
    ├── Form submission → INSERT ke contacts_messages
    └── Success/error message
```

## 🔄 Data Flow Diagram

### Upload Artikel (Create)

```
admin/article_form.php
    ├── Form POST → Validate input
    ├── Upload image → /uploads/articles/
    ├── INSERT into articles table
    │   ├── category_id (FK → categories)
    │   ├── user_id (FK → users)
    │   └── image filename
    └── Redirect → admin/articles.php

admin/articles.php
    └── Query articles + JOIN categories & users
        └── Display list with CRUD buttons
```

### Edit Artikel (Update)

```
admin/article_form.php?edit=ID
    ├── Query article by ID
    ├── Load form with existing data
    ├── On submit → UPDATE articles
    ├── Delete old image (if new image uploaded)
    ├── Upload new image
    └── Redirect → admin/articles.php
```

### Delete Artikel

```
admin/articles.php?delete=ID
    ├── Query article + get image filename
    ├── DELETE from database
    ├── Delete image file from /uploads/articles/
    └── Redirect dengan success message
```

### View Pesan Kontak

```
pages/contact.php (Form submission)
    ├── Validate input (name, email, subject, message)
    ├── INSERT into contacts_messages
    ├── Show success message
    └── Email notification (optional)
        ↓
admin/messages.php
    ├── Query contacts_messages (sorted by is_read & created_at)
    ├── Show list dengan unread badge
    ├── Toggle is_read status (mark read/unread)
    ├── Modal untuk view full message
    └── Delete message button
        ↓
admin/index.php (Dashboard)
    ├── COUNT unread messages
    └── Show recent messages
```

## 📁 File Dependencies Map

```
Root Files:
├── index.php
│   ├── requires: config/database.php
│   ├── requires: includes/functions.php
│   └── displays: header.php, footer.php
├── header.php
│   ├── requires: config/database.php
│   ├── requires: includes/functions.php
│   └── queries: categories
├── footer.php
│   └── Static content + links
└── page-template.php (Template reference)

Config:
├── config/database.php
│   └── PDO connection setup

Includes:
├── includes/functions.php (Helper functions)
├── includes/navbar.php (Dynamic navbar)
└── includes/auth_check.php (Auth validation)

Admin Pages:
├── admin/login.php
│   └── No dependencies (except database)
├── admin/index.php (Dashboard)
│   └── All dependencies
├── admin/categories.php
├── admin/articles.php → admin/article_form.php
├── admin/gallery.php → admin/gallery_form.php
├── admin/events.php → admin/event_form.php
├── admin/clients.php → admin/clients_form.php
├── admin/profile.php
├── admin/contact.php
├── admin/users.php
├── admin/messages.php
└── admin/logout.php

Frontend Pages:
├── pages/about.php
├── pages/visi_misi.php
├── pages/programs.php
├── pages/artikel_list.php
├── pages/artikel_detail.php
├── pages/events.php
├── pages/event_detail.php
├── pages/gallery.php
├── pages/clients.php
└── pages/contact.php

Assets:
├── css/ (Bootstrap + custom CSS)
├── js/ (Bootstrap + custom JS)
└── images/ (Logo, KOMPUTER.png, slides, favicon)

Uploads:
├── uploads/articles/
├── uploads/events/
├── uploads/gallery/
└── uploads/clients/
```

## 🎯 Database Query Patterns

### Query Pattern 1: SELECT dengan JOIN

```php
// Digunakan di: articles.php, artikel_list.php, artikel_detail.php
SELECT a.*, c.name as category, u.name as author
FROM articles a
LEFT JOIN categories c ON a.category_id = c.id
LEFT JOIN users u ON a.user_id = u.id
ORDER BY a.created_at DESC
```

### Query Pattern 2: Single Row Tables

```php
// Digunakan di: profile.php, contact.php
SELECT * FROM profile WHERE id = 1  // Always id = 1
UPDATE profile SET ... WHERE id = 1
```

### Query Pattern 3: Count & Statistics

```php
// Digunakan di: admin/index.php
SELECT COUNT(*) as count FROM articles
SELECT COUNT(*) as count FROM contacts_messages WHERE is_read = 0
```

### Query Pattern 4: Pagination

```php
// Digunakan di: articles.php, gallery.php, artikel_list.php
SELECT * FROM articles
ORDER BY created_at DESC
LIMIT ? OFFSET ?
```

## 🔐 Authentication & Authorization

```
Login Flow:
admin/login.php
    ├── POST email & password
    ├── Query users table by email
    ├── Verify password dengan password_verify()
    ├── Set $_SESSION['user_id'], ['user_name'], ['user_role']
    └── Redirect → admin/index.php
        ↓
Session Check (di semua admin pages):
    ├── if (!isset($_SESSION['user_id'])) redirect to login.php
    ├── Query unread_messages count
    └── Display sidebar dengan user info
        ↓
Logout:
    └── admin/logout.php → destroy session → redirect to login.php
```

## 📤 File Upload System

```
Upload Process:
1. User submit form dengan file
2. includes/functions.php::upload_image()
   ├── Check error & size
   ├── Validate MIME type
   ├── Validate extension (.jpg, .jpeg, .png, .gif)
   ├── Generate unique filename
   ├── Move file ke folder upload
   └── Return filename
3. INSERT/UPDATE record dengan filename
4. Store file di:
   ├── /uploads/articles/ (articles)
   ├── /uploads/events/ (events)
   ├── /uploads/gallery/ (gallery)
   └── /uploads/clients/ (clients)

Delete Process:
1. Query database → get filename
2. DELETE from database
3. unlink() file dari folder
```

## 🔗 URL Routing Patterns

```
Frontend:
/index.php → Homepage
/pages/about.php → About
/pages/artikel_list.php → Article list (+ ?cat=ID for filter)
/pages/artikel_detail.php?id=ID → Article detail
/pages/events.php → Events list
/pages/event_detail.php?id=ID → Event detail
/pages/gallery.php → Gallery
/pages/clients.php → Clients
/pages/contact.php → Contact form

Admin:
/admin/login.php → Login page
/admin/index.php → Dashboard
/admin/articles.php → List articles (+ ?page=NUM)
/admin/article_form.php → Create (+ ?edit=ID for edit)
/admin/categories.php → Manage categories (+ ?edit=ID)
/admin/gallery.php → List gallery (+ ?page=NUM)
/admin/gallery_form.php → Upload photo (+ ?edit=ID)
/admin/events.php → List events (+ ?page=NUM)
/admin/event_form.php → Create event (+ ?edit=ID)
/admin/clients.php → List clients (+ ?page=NUM)
/admin/clients_form.php → Create client (+ ?edit=ID)
/admin/profile.php → Edit profile
/admin/contact.php → Edit contact info
/admin/messages.php → View messages (+ ?action=mark_read/unread&id=ID)
/admin/users.php → Manage users (+ ?delete=ID)
/admin/logout.php → Logout
```

## ✅ Validasi & Error Handling

### Input Validation

```php
// Di admin form pages
- Required fields check
- Email format validation (via filter_var)
- File size & type validation
- Slug uniqueness check
```

### Error Messages

```php
- Display di alert box
- Redirect dengan error parameter (jika perlu)
- Log database errors
```

## 📋 Kesimpulan Alur Sistem

Sistem ini adalah **modular CRUD website** dengan struktur:

1. **Frontend** - Public pages yang menampilkan data dari database
2. **Admin** - CRUD interface untuk manage semua konten
3. **Database** - 9 tables dengan relasi terstruktur
4. **Functions** - Reusable helper functions
5. **Assets** - Bootstrap + custom CSS/JS

**Semua files saling terhubung melalui**:

- Database queries
- Session management
- File includes
- Form submissions
- Dynamic content display

---

**Created by:** Hafiz Batubara  
**Email:** hapisbatubara@gmail.com  
**Date:** 2024-12-01
