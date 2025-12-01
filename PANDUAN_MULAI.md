# 🚀 PANDUAN MULAI CEPAT (Getting Started Guide)

Halo! Ini adalah panduan step-by-step untuk langsung mulai dengan sistem Anda. Mudah dan cepat! 😊

---

## 🎯 5 MENIT SETUP

### Step 1: Import Database (1 menit)

```bash
# Buka terminal/command prompt di folder project
cd c:\xampp\htdocs\jwdtugas

# Import database
mysql -u root -p < install.sql

# Masukkan password MySQL (default: kosong, tekan Enter)
# Done! ✅
```

### Step 2: Verifikasi Database (1 menit)

```bash
# Login ke MySQL
mysql -u root -p

# Pilih database
USE jwd_company;

# Lihat semua tables
SHOW TABLES;

# Harusnya ada 9 tables:
# - users
# - categories
# - articles
# - gallery
# - events
# - clients
# - profile
# - contact
# - contacts_messages

# Cek admin user
SELECT * FROM users;

# Seharusnya ada 1 user:
# Email: admin@polmed.ac.id
# Password: password123 (hashed)

# Keluar
EXIT;
```

### Step 3: Start Aplikasi (1 menit)

```bash
# Buka XAMPP Control Panel
# Start Apache
# Start MySQL

# Atau gunakan terminal
cd c:\xampp
apache_start.bat
```

### Step 4: Akses Website (1 menit)

Buka browser dan ketik:

```
http://localhost/jwdtugas/
```

Seharusnya melihat homepage dengan navbar, banner, dan content! ✅

### Step 5: Login Admin (1 menit)

Buka:

```
http://localhost/jwdtugas/admin/login.php
```

Login dengan:

- **Email:** `admin@polmed.ac.id`
- **Password:** `password123`

Seharusnya masuk ke dashboard dengan statistics! ✅

---

## 📱 STRUKTUR WEBSITE

### Frontend (Halaman Public)

```
Homepage: http://localhost/jwdtugas/
Tentang:  http://localhost/jwdtugas/pages/about.php
Artikel:  http://localhost/jwdtugas/pages/artikel_list.php
Gallery:  http://localhost/jwdtugas/pages/gallery.php
Events:   http://localhost/jwdtugas/pages/events.php
Partners: http://localhost/jwdtugas/pages/partners.php
Kontak:   http://localhost/jwdtugas/pages/contact.php
```

### Admin Panel (Halaman Admin)

```
Login:        http://localhost/jwdtugas/admin/login.php
Dashboard:    http://localhost/jwdtugas/admin/index.php
Kategori:     http://localhost/jwdtugas/admin/categories.php
Artikel:      http://localhost/jwdtugas/admin/articles.php
Gallery:      http://localhost/jwdtugas/admin/gallery.php
Events:       http://localhost/jwdtugas/admin/events.php
Partners:     http://localhost/jwdtugas/admin/clients.php
Profile:      http://localhost/jwdtugas/admin/profile.php
Contact Info: http://localhost/jwdtugas/admin/contact.php
Pesan Kontak: http://localhost/jwdtugas/admin/messages.php
Users:        http://localhost/jwdtugas/admin/users.php
```

---

## 🎓 TUTORIAL: BUAT ARTIKEL PERTAMA

Ikuti langkah ini untuk membuat artikel pertama Anda:

### 1. Login Admin

- Buka: http://localhost/jwdtugas/admin/login.php
- Email: `admin@polmed.ac.id`
- Password: `password123`
- Klik Login

### 2. Pilih Menu Artikel

- Di sidebar, klik "Artikel"
- Atau buka: http://localhost/jwdtugas/admin/articles.php

### 3. Tambah Artikel Baru

- Klik tombol "+ Tambah Artikel"
- Formulir akan terbuka

### 4. Isi Form

```
Kategori:    Pilih dari dropdown (misal: "Teknologi")
Judul:       "Tips Membuat Website yang SEO-Friendly"
Slug:        Akan otomatis isi, atau edit manual
Ringkasan:   "Tips singkat untuk membuat website yang SEO-friendly..."
Isi Artikel: "Di era digital ini, memiliki website yang SEO-friendly..."
Gambar:      Pilih file dari komputer
```

### 5. Simpan

- Klik tombol "Simpan Artikel"
- Artikel tersimpan! ✅

### 6. Lihat di Frontend

- Buka: http://localhost/jwdtugas/pages/artikel_list.php
- Seharusnya artikel Anda muncul di list! ✅

---

## 🖼️ TUTORIAL: UPLOAD GALLERY

### 1. Buka Gallery Admin

- Login dulu (jika belum)
- Di sidebar, klik "Gallery"
- Atau: http://localhost/jwdtugas/admin/gallery.php

### 2. Upload Foto

- Klik "+ Tambah Foto"
- Isi formulir:

```
Judul:    "Ruang Meeting Kantor"
Keterangan: "Ruang meeting yang nyaman dan modern"
Foto:     Pilih file (JPG, PNG, GIF - max 5MB)
```

### 3. Simpan

- Klik "Simpan Foto"
- Foto otomatis di-resize dan di-simpan ✅

### 4. Lihat di Frontend

- Buka: http://localhost/jwdtugas/pages/gallery.php
- Foto Anda muncul di gallery! ✅

---

## 📧 TUTORIAL: TERIMA PESAN KONTAK

Ketika visitor submit contact form, akan masuk ke admin panel:

### 1. Visitor Submit Form

- Buka: http://localhost/jwdtugas/pages/contact.php
- Isi form dengan:

```
Nama:     "Andi Suryanto"
Email:    "andi@example.com"
Subjek:   "Ingin Bekerjasama"
Pesan:    "Saya tertarik untuk bermitra dengan perusahaan Anda..."
```

- Klik "Kirim Pesan"

### 2. Admin Lihat Pesan

- Login ke admin panel
- Di sidebar, ada badge "1" di "Pesan" (unread messages)
- Klik "Pesan"
- Atau: http://localhost/jwdtugas/admin/messages.php

### 3. Manage Pesan

Anda bisa:

- 👁️ View pesan lengkap (klik nama)
- ✅ Mark sebagai dibaca
- 📝 Reply (optional, kalau ada fitur)
- 🗑️ Delete pesan

---

## 🎨 CUSTOMIZE HALAMAN

### 1. Edit Profil Perusahaan

- Login admin
- Klik "Profile"
- Edit:
  - About (Tentang perusahaan)
  - History (Sejarah)
  - Vision (Visi)
  - Mission (Misi)
- Klik Save ✅

Info ini akan ditampilkan di halaman About.

### 2. Edit Informasi Kontak

- Login admin
- Klik "Contact"
- Edit:
  - Alamat
  - Nomor Telepon
  - Email
- Klik Save ✅

Info ini akan ditampilkan di footer dan halaman Kontak.

### 3. Edit Kategori Artikel

- Login admin
- Klik "Kategori"
- Anda bisa:
  - ➕ Tambah kategori baru
  - ✏️ Edit nama kategori
  - 🗑️ Hapus kategori (jika tidak ada artikel)

---

## ⚙️ KONFIGURASI DATABASE

Jika MySQL Anda tidak default, edit file ini:

**File:** `config/database.php`

```php
<?php
$host = 'localhost';      // Ganti jika server berbeda
$db = 'jwd_company';      // Nama database (sesuaikan)
$user = 'root';           // Username MySQL
$password = '';           // Password MySQL (jika ada)
$port = 3306;             // Port MySQL (biasanya 3306)

// Koneksi
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
$conn = new PDO($dsn, $user, $password);
?>
```

**Contoh dengan password:**

```php
$user = 'admin_user';
$password = 'mySuperPassword123';
```

---

## 🔒 KEAMANAN PERTAMA KALI

### ⚠️ PENTING: Ubah Password Admin!

```
1. Login dengan: admin@polmed.ac.id / password123
2. Buka: Admin Panel → Users → Edit User Admin
3. Ubah password ke yang kuat
4. Save
5. Logout & Login dengan password baru
```

Password yang kuat harus:

- ✅ Minimal 8 karakter
- ✅ Kombinasi huruf, angka, simbol
- ✅ Tidak mudah ditebak
- ✅ Unik & berubah secara berkala

---

## 🐛 TROUBLESHOOTING CEPAT

### ❌ "MySQL Connection Error"

```
Solusi:
1. Pastikan MySQL sudah jalan (XAMPP)
2. Cek username & password di config/database.php
3. Cek nama database (jwd_company)
4. Cek MySQL listening di localhost:3306
```

### ❌ "Database not found"

```
Solusi:
1. Login MySQL: mysql -u root -p
2. Lihat databases: SHOW DATABASES;
3. Jika tidak ada jwd_company, import ulang: mysql -u root -p < install.sql
4. Cek lagi: SHOW DATABASES;
```

### ❌ "Upload file gagal"

```
Solusi:
1. Cek folder uploads/ ada
2. Cek permissions (chmod 755 uploads/)
3. Cek ukuran file (max 5MB)
4. Cek tipe file (JPG, PNG, GIF, PDF)
5. Cek disk space
```

### ❌ "Admin login tidak bisa"

```
Solusi:
1. Cek database punya user tabel
2. Cek ada admin user: SELECT * FROM users;
3. Reset password admin:
   UPDATE users SET password = '$2y$10$...' WHERE email='admin@polmed.ac.id';
4. Atau buat user baru via MySQL
```

### ❌ "Halaman blank"

```
Solusi:
1. Cek error logs: nano /var/log/apache2/error.log
2. Enable debug mode di config
3. Cek syntax PHP: php -l filename.php
4. Cek database connection
5. Cek file paths di config
```

---

## 📚 FILE DOKUMENTASI LENGKAP

Setelah setup, baca dokumentasi ini untuk deeper understanding:

### 1. **README.md** (Start here!)

- Overview sistem
- Feature list
- Quick setup
- Troubleshooting basics

### 2. **SYSTEM_FLOW.md** (Must read!)

- Arsitektur sistem lengkap
- Database relationships
- Data flow diagrams
- File dependencies
- Query patterns
- URL routing

### 3. **QUICK_REFERENCE.md** (Keep handy!)

- Common tasks
- Database queries
- Function references
- Cheat sheet untuk developers

### 4. **RINGKASAN_ANALISIS.md** (Summary)

- Ringkasan sistem
- Key statistics
- FAQ umum
- Next steps

### 5. **DEPLOYMENT_CHECKLIST.md** (Before production)

- Production checklist
- Deployment steps
- Security review
- Monitoring

---

## 🎯 LANGKAH SELANJUTNYA

Setelah setup selesai, lakukan ini:

### Minggu 1:

- [ ] Baca README.md
- [ ] Explore semua halaman admin
- [ ] Buat 3 artikel sample
- [ ] Upload 5 gambar ke gallery
- [ ] Ubah profile perusahaan
- [ ] Ubah contact info
- [ ] Ubah admin password

### Minggu 2:

- [ ] Baca SYSTEM_FLOW.md
- [ ] Test semua fitur CRUD
- [ ] Coba submit contact form
- [ ] Test upload file dengan berbagai ukuran
- [ ] Test di berbagai browser & device
- [ ] Siapkan content (artikel, foto, info)

### Minggu 3:

- [ ] Siapkan domain (jika belum)
- [ ] Deploy ke server (jika siap)
- [ ] Setup SSL/HTTPS
- [ ] Setup email notifications (optional)
- [ ] Test production environment
- [ ] Monitor logs & performance

### Minggu 4:

- [ ] Kumpulkan feedback
- [ ] Fix bugs & issues
- [ ] Optimize performance
- [ ] Backup database regularly
- [ ] Plan enhancements
- [ ] Go LIVE! 🎉

---

## 💬 PERTANYAAN UMUM

**Q: Berapa lama setup?**
A: 5-10 menit jika semuanya lancar.

**Q: Apakah perlu coding?**
A: Tidak! Semua sudah siap pakai. Tinggal setup & customize content.

**Q: Bisa customize tampilan?**
A: Ya! Edit CSS di `assets/css/styles.css` atau edit templates.

**Q: Berapa banyak artikel yang bisa di-upload?**
A: Unlimited! Database sudah siap untuk ribuan artikel.

**Q: Apakah aman untuk production?**
A: Ya! Sudah implement security best practices (PDO, bcrypt, input sanitization).

**Q: Bagaimana backup?**
A: Export database: `mysqldump -u root -p jwd_company > backup.sql`

**Q: Bisakah di-scale?**
A: Ya, struktur modular memudahkan expansion & scaling.

**Q: Apa yang perlu maintenance?**
A: Database backup regular, PHP/MySQL updates, monitor error logs.

---

## 🚀 SIAP UNTUK DEPLOYMENT?

Ketika siap untuk production, ikuti:

1. Baca `DEPLOYMENT_CHECKLIST.md`
2. Siapkan server/hosting
3. Configure domain
4. Import database production
5. Set permissions
6. Test sebelum go-live
7. Monitor setelah launch

---

## 📞 BANTUAN LEBIH LANJUT

### Dokumentasi:

- 📖 Baca README.md
- 🗂️ Baca SYSTEM_FLOW.md
- 📚 Baca QUICK_REFERENCE.md

### Troubleshooting:

- 🔍 Cek folder includes/functions.php untuk available functions
- 📋 Cek database schema di SYSTEM_FLOW.md
- 📝 Baca comments di setiap file PHP

### Emergency:

- 🚨 Check error logs
- 🔧 Verify database connection
- 🐛 Debug satu halaman di a time

---

## ✅ CHECKLIST PERTAMA KALI

Setelah setup, pastikan:

- [ ] Database imported successfully
- [ ] Website homepage loads
- [ ] Admin login works
- [ ] Dashboard shows stats
- [ ] Sidebar navigation works
- [ ] Unread messages badge visible
- [ ] Upload directory exists
- [ ] All CSS/JS loaded (no 404 errors)
- [ ] Profile page editable
- [ ] Contact page shows form
- [ ] Admin password changed from default

---

## 🎉 SELAMAT!

Anda sudah setup website dengan sukses! 🎊

**Saatnya untuk:**

1. ✅ Explore sistem
2. ✅ Customize dengan content Anda
3. ✅ Test semua fitur
4. ✅ Siapkan untuk production
5. ✅ Deploy & Go LIVE!

---

## 📞 SUPPORT & RESOURCES

| Resource        | Link                      |
| --------------- | ------------------------- |
| README.md       | ./README.md               |
| System Flow     | ./SYSTEM_FLOW.md          |
| Quick Reference | ./QUICK_REFERENCE.md      |
| Checklist       | ./DEPLOYMENT_CHECKLIST.md |
| Summary         | ./RINGKASAN_ANALISIS.md   |

---

**Happy Coding! 🚀**

Semoga sistem ini membantu project Anda berkembang. Jika ada pertanyaan, cek dokumentasi atau bacalah source code - semuanya sudah well-commented! 😊

Dibuat dengan ❤️ oleh **Hafiz Batubara**

---

**Versi:** 1.0.0  
**Last Updated:** 2024-12-01  
**Status:** ✅ Production Ready
