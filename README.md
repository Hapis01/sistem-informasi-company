# Sistem Informasi Prodi Manajemen Informatika

Sistem website komprehensif untuk Program Studi Manajemen Informatika yang dilengkapi dengan admin panel untuk manajemen konten, artikel, galeri, event, dan pesan kontak.

## 📋 Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Prasyarat](#prasyarat)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Penggunaan](#penggunaan)
- [Struktur Database](#struktur-database)
- [Akun Default](#akun-default)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)
- [Author](#author)

## 🎯 Fitur Utama

### Frontend

- **Homepage** dengan slider hero dan statistik
- **Halaman Tentang Kami** dengan informasi detail
- **Visi & Misi** Program Studi
- **Daftar Program** studi dan kurikulum
- **Artikel & Blog** dengan kategori
- **Galeri Foto** dengan lightbox viewer
- **Event & Acara** dengan detail lengkap
- **Klien & Mitra** asosiatif
- **Formulir Kontak** dengan validasi
- **Responsive Design** untuk semua device

### Admin Panel

- **Dashboard** dengan statistik real-time
- **Manajemen Artikel** (CRUD lengkap)
- **Manajemen Kategori** artikel
- **Manajemen Galeri** foto
- **Manajemen Event** acara
- **Manajemen Klien/Mitra**
- **Manajemen Profile** prodi
- **Manajemen Kontak** informasi
- **Manajemen Pengguna** admin
- **Manajemen Pesan Masuk** dari kontak
- **Sistem Autentikasi** dengan session
- **Badge Notifikasi** pesan belum dibaca

## 🛠️ Teknologi yang Digunakan

- **PHP** 7.4+
- **MySQL/MariaDB** 5.7+
- **Bootstrap** 5.3.8 (Offline)
- **PDO** untuk database connection
- **JavaScript** Vanilla
- **CSS3** dengan animasi gradien
- **Bootstrap Icons** untuk iconography

## 📦 Prasyarat

Sebelum memulai, pastikan sistem Anda memiliki:

- **PHP** 7.4 atau lebih tinggi
- **MySQL** atau **MariaDB** 5.7+
- **Apache** web server (atau server lainnya yang support PHP)
- **Composer** (opsional, untuk dependency management)
- **Git** (untuk clone repository)

### Cara Mengecek Versi

```bash
# Cek versi PHP
php -v

# Cek versi MySQL
mysql -V

# Cek Apache modules
apache2ctl -M | grep rewrite
```

## 💾 Instalasi

### 1. Clone Repository

```bash
# Clone dari GitHub
git clone https://github.com/username/jwdtugas.git

# Masuk ke folder project
cd jwdtugas
```

### 2. Setup Database

```bash
# Buka MySQL CLI
mysql -u root -p

# Import database setup (otomatis membuat database + tables + default admin)
mysql -u root -p < install.sql

# Atau gunakan MySQL CLI langsung
mysql -u root -p
source /path/to/jwdtugas/install.sql;
```

**File SQL yang digunakan:**

- `install.sql` - Complete setup (recommended ✅)
  - ✅ Membuat database
  - ✅ Membuat semua 9 tables
  - ✅ Insert default admin user
  - ✅ Insert default categories
  - ✅ Setup complete dengan verification

### 3. Konfigurasi File

Buat file konfigurasi di folder `config/`:

```bash
# Copy atau buat file baru
cp config/database.php.example config/database.php
```

Edit file `config/database.php`:

```php
<?php
// Konfigurasi database
define('DB_HOST', 'localhost');      // Host database
define('DB_USER', 'root');           // Username MySQL
define('DB_PASS', '');               // Password MySQL (kosong jika default)
define('DB_NAME', 'jwd_company');    // Nama database

// PDO Connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
```

### 4. Setup Folder Uploads

Pastikan folder `uploads` dan subfolder memiliki permission yang tepat:

```bash
# Buat folder uploads jika belum ada
mkdir -p uploads/articles
mkdir -p uploads/events
mkdir -p uploads/gallery
mkdir -p uploads/clients

# Set permission (Linux/Mac)
chmod 755 uploads
chmod 755 uploads/articles
chmod 755 uploads/events
chmod 755 uploads/gallery
chmod 755 uploads/clients
```

### 5. Virtual Host Setup (Opsional)

Jika menggunakan Apache dengan virtual host:

```apache
<VirtualHost *:80>
    ServerName jwdtugas.local
    ServerAlias www.jwdtugas.local

    DocumentRoot /var/www/html/jwdtugas

    <Directory /var/www/html/jwdtugas>
        AllowOverride All
        Require all granted

        RewriteEngine On
        RewriteBase /
        RewriteCond %{REQUEST_FILENAME} !-f
        RewriteCond %{REQUEST_FILENAME} !-d
        RewriteRule ^(.*)$ index.php?/$1 [QSA,L]
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/jwdtugas-error.log
    CustomLog ${APACHE_LOG_DIR}/jwdtugas-access.log combined
</VirtualHost>
```

Enable virtual host:

```bash
sudo a2ensite jwdtugas.conf
sudo systemctl restart apache2
```

### 6. Menggunakan Docker (Opsional)

Jika menggunakan Docker:

```bash
# Build image
docker build -t jwdtugas .

# Run container
docker run -d -p 8080:80 \
  -e DB_HOST=db \
  -e DB_USER=root \
  -e DB_PASS=password \
  -e DB_NAME=jwd_company \
  --name jwdtugas-app \
  jwdtugas

# Akses via http://localhost:8080
```

## ⚙️ Konfigurasi

### Environment Variables

Buat file `.env` di root folder (opsional):

```env
# Database Configuration
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=jwd_company

# Application
APP_NAME=Prodi MI
APP_URL=http://localhost/jwdtugas
APP_ENV=development
APP_DEBUG=true

# Email (untuk notifikasi)
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USER=your-email@gmail.com
MAIL_PASS=your-password
```

### Konfigurasi PHP

Pastikan `php.ini` memiliki setting:

```ini
; Upload file maximum
upload_max_filesize = 10M
post_max_size = 10M

; Timezone
date.timezone = Asia/Jakarta

; Display errors (development only)
display_errors = On
error_reporting = E_ALL
```

## 🚀 Penggunaan

### 📖 Dokumentasi Sistem

Sebelum mulai menggunakan, **sangat direkomendasikan** untuk membaca dokumentasi alur sistem:

- **`SYSTEM_FLOW.md`** - Dokumentasi lengkap alur sistem
  - Arsitektur aplikasi
  - Database schema dan relasi
  - Flow data antar file
  - URL routing patterns
  - Authentication & authorization
  - File upload system
  - Query patterns

Baca file ini jika ingin memahami bagaimana sistem bekerja secara keseluruhan!

1. **Frontend (Public)**

   ```
   http://localhost/jwdtugas/
   atau
   http://jwdtugas.local/
   ```

2. **Admin Panel**
   ```
   http://localhost/jwdtugas/admin/
   atau
   http://jwdtugas.local/admin/
   ```

### Login Admin

**URL**: `http://localhost/jwdtugas/admin/login.php`

**Akun Default**:

- **Email**: `admin@polmed.ac.id`
- **Password**: `password123`

⚠️ **PENTING**: Ganti password default setelah login pertama kali!

### Menu Admin

Setelah login, Anda dapat mengakses:

1. **Dashboard** - Statistik dan overview
2. **Kategori Artikel** - Kelola kategori
3. **Artikel** - CRUD artikel blog
4. **Gallery** - Upload dan manage foto
5. **Event** - Kelola event acara
6. **Klien/Mitra** - Kelola partner bisnis
7. **Profile Prodi** - Edit info program studi
8. **Kontak** - Edit informasi kontak
9. **Pesan Masuk** - Lihat pesan dari kontak
10. **Kelola User** - Manage user admin
11. **Logout** - Keluar dari admin

## 📊 Struktur Database

### Tabel Utama

**users** - Akun admin

```sql
id, email, password, name, created_at, updated_at
```

**categories** - Kategori artikel

```sql
id, name, slug, description, created_at, updated_at
```

**articles** - Artikel dan blog

```sql
id, category_id, user_id, title, slug, excerpt, content, image, created_at, updated_at
```

**gallery** - Foto gallery

```sql
id, title, description, image, created_at, updated_at
```

**events** - Event dan acara

```sql
id, title, slug, description, event_date, image, created_at, updated_at
```

**clients** - Klien dan mitra

```sql
id, name, logo, website, created_at, updated_at
```

**profile** - Profil prodi

```sql
id, vision, mission, about, history, created_at, updated_at
```

**contact** - Informasi kontak

```sql
id, phone, email, address, maps_embed, created_at, updated_at
```

**contacts_messages** - Pesan dari form kontak

```sql
id, name, email, subject, message, is_read, created_at
```

## 🔐 Keamanan

### Best Practices yang Diterapkan

1. **Password Hashing** menggunakan bcrypt
2. **Prepared Statements** untuk mencegah SQL injection
3. **Input Sanitization** untuk XSS prevention
4. **Session Management** dengan timeout
5. **CSRF Token** (implementasi recommended)
6. **HTTPS** (recommended untuk production)

### Rekomendasi Keamanan

```php
// Update password admin
// 1. Login ke admin panel
// 2. Buka Kelola User
// 3. Edit akun admin
// 4. Ganti password dengan yang kuat

// Generate password hash (if needed)
$password = password_hash('new_password_123', PASSWORD_BCRYPT);
```

### Backup Database

```bash
# Backup regular
mysqldump -u root -p jwd_company > backup_jwd_company_$(date +%Y%m%d).sql

# Restore dari backup
mysql -u root -p jwd_company < backup_jwd_company_20231201.sql
```

## 📁 Struktur Folder

```
jwdtugas/
├── admin/                    # Admin panel files
│   ├── login.php
│   ├── index.php            # Dashboard
│   ├── articles.php
│   ├── article_form.php
│   ├── categories.php
│   ├── gallery.php
│   ├── gallery_form.php
│   ├── events.php
│   ├── event_form.php
│   ├── clients.php
│   ├── clients_form.php
│   ├── profile.php
│   ├── contact.php
│   ├── users.php
│   ├── messages.php         # Pesan masuk
│   └── logout.php
├── assets/
│   ├── images/              # Logo dan gambar
│   ├── css/                 # Bootstrap & custom CSS
│   └── js/                  # Bootstrap & custom JS
├── config/
│   └── database.php         # Konfigurasi database
├── includes/
│   ├── functions.php        # Fungsi helper
│   ├── navbar.php           # Navigation bar
│   └── auth_check.php       # Authentication logic
├── pages/                   # Halaman frontend
│   ├── about.php
│   ├── visi_misi.php
│   ├── programs.php
│   ├── artikel_list.php
│   ├── artikel_detail.php
│   ├── events.php
│   ├── event_detail.php
│   ├── gallery.php
│   ├── clients.php
│   └── contact.php
├── uploads/                 # User uploads
│   ├── articles/
│   ├── events/
│   ├── gallery/
│   └── clients/
├── css/                     # CSS styles
│   └── styles.css
├── js/                      # JavaScript
│   └── scripts.js
├── index.php               # Homepage
├── header.php              # Header global
├── footer.php              # Footer global
├── page-template.php       # Template reference
├── install.sql             # Database installation
├── SYSTEM_FLOW.md          # Analisis alur sistem (📖 BACA INI!)
└── README.md              # This file
```

## 🐛 Troubleshooting

### Problem: 404 Not Found

**Solusi**:

- Pastikan mod_rewrite Apache diaktifkan: `a2enmod rewrite`
- Cek .htaccess di root folder
- Verifikasi DocumentRoot di virtual host

### Problem: Upload Gambar Gagal

**Solusi**:

```bash
# Check folder permission
ls -la uploads/

# Cek ukuran max upload di php.ini
# upload_max_filesize = 10M
# post_max_size = 10M
```

### Problem: Database Connection Error

**Solusi**:

```bash
# Verifikasi MySQL berjalan
sudo systemctl status mysql

# Test koneksi
mysql -u root -p -e "USE jwd_company; SHOW TABLES;"

# Cek hostname yang benar
ping localhost
```

### Problem: Admin Login Gagal

**Solusi**:

1. Verify email: `admin@polmed.ac.id`
2. Verify password: `password123`
3. Cek database:
   ```sql
   SELECT * FROM users WHERE email = 'admin@polmed.ac.id';
   ```

## 📝 Changelog

### Version 1.0.0 (2024-12-01)

- ✅ Initial release
- ✅ Frontend complete (11 halaman)
- ✅ Admin panel complete (15 halaman)
- ✅ Database dengan 9 tabel
- ✅ Manajemen pesan kontak
- ✅ Responsive design
- ✅ Dark gradient UI

## 🤝 Kontribusi

Kami welcome kontribusi! Silakan:

1. Fork repository
2. Buat feature branch: `git checkout -b feature/AmazingFeature`
3. Commit changes: `git commit -m 'Add AmazingFeature'`
4. Push ke branch: `git push origin feature/AmazingFeature`
5. Buat Pull Request

### Coding Standards

- PSR-12 untuk PHP
- Indentation: 4 spaces
- Naming: camelCase untuk variables, PascalCase untuk classes
- Comments dalam bahasa Indonesia

## 📄 Lisensi

Project ini dilisensikan di bawah **MIT License** - lihat file [LICENSE](LICENSE) untuk detail.

## 👤 Author

**Hafiz Batubara**

- Email: [hapisbatubara@gmail.com](mailto:hapisbatubara@gmail.com)
- GitHub: [@Hapis01](https://github.com/Hapis01)
- Website: [hafizbatubara.my.id](https://hafizbatubara.my.id)

## ❓ FAQ

### Q: Berapa banyak user admin yang bisa ditambah?

A: Tidak ada limit. Anda bisa menambah sebanyak yang diperlukan melalui halaman Kelola User.

### Q: Bagaimana cara backup database?

A: Gunakan perintah mysqldump atau phpMyAdmin. Lihat bagian Backup Database di atas.

### Q: Apakah support untuk multilingual?

A: Saat ini support Bahasa Indonesia saja. Future version akan menambah multi-language.

### Q: Bagaimana menambah halaman baru?

A: Copy file `page-template.php` di folder root, rename, dan edit sesuai kebutuhan.

### Q: Apakah support untuk Composer?

A: Belum menggunakan Composer untuk dependencies eksternal, semua library sudah included.

## 📞 Support

Jika ada pertanyaan atau issue, silakan:

- Buat issue di GitHub
- Email: hapisbatubara@gmail.com
- Hubungi melalui form kontak di website

## 🙏 Terima Kasih

Terima kasih kepada:

- **Bootstrap Team** untuk framework UI
- **PHP Community** untuk dokumentasi
- **All Contributors** yang telah membantu

---

**Made with ❤️ by Hafiz Batubara**

_Last Updated: December 1, 2024_
