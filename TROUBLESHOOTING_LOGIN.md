# Troubleshooting Login Admin

## Masalah: Tidak bisa login dengan email ressa@email dan password ressa123

### Langkah-langkah Debug:

#### 1. **Jalankan Test Login**
Buka file `test_login.php` di browser untuk mengecek:
- Koneksi database
- Data admin di database
- Query login
- Session management

#### 2. **Jalankan Debug Lengkap**
Buka file `debug_login.php` di browser untuk:
- Melihat struktur tabel admin
- Mengecek data admin yang ada
- Test query login dengan debugging detail

#### 3. **Setup Ulang Admin**
Buka file `setup_admin.php` di browser untuk:
- Menghapus data admin lama
- Menambahkan data admin baru
- Test login functionality

### Kemungkinan Penyebab Masalah:

#### A. **Database Connection**
- Pastikan XAMPP MySQL berjalan
- Cek file `koneksi.php` - pastikan nama database benar
- Cek apakah database `cars` sudah dibuat

#### B. **Tabel Admin**
- Pastikan tabel `admin` sudah dibuat
- Cek struktur tabel dengan `DESCRIBE admin`
- Pastikan field `nama` dan `pasword` ada

#### C. **Data Admin**
- Pastikan data admin sudah dimasukkan ke database
- Cek dengan query: `SELECT * FROM admin`
- Pastikan nama: `ressa@email` dan password: `ressa123`

#### D. **Session Issues**
- Pastikan PHP session aktif
- Cek permission folder untuk session storage
- Restart web server jika diperlukan

### Solusi Cepat:

1. **Buka `test_login.php`** - akan otomatis menambahkan admin jika tidak ada
2. **Buka `setup_admin.php`** - akan memperbarui data admin
3. **Coba login lagi** dengan:
   - Email: `ressa@email`
   - Password: `ressa123`

### Query Manual untuk Database:

```sql
-- Cek tabel admin
SHOW TABLES LIKE 'admin';

-- Cek struktur tabel
DESCRIBE admin;

-- Cek data admin
SELECT * FROM admin;

-- Hapus data lama (jika ada)
DELETE FROM admin;

-- Tambah admin baru
INSERT INTO admin (nama, pasword) VALUES ('ressa@email', 'ressa123');

-- Test query login
SELECT * FROM admin WHERE nama = 'ressa@email' AND pasword = 'ressa123';
```

### File Debug yang Tersedia:

- `test_login.php` - Test dasar sistem login
- `debug_login.php` - Debug lengkap database dan query
- `setup_admin.php` - Setup dan perbaikan data admin

### Jika Masih Bermasalah:

1. Cek error log PHP di XAMPP
2. Pastikan semua file PHP bisa diakses
3. Coba buat database baru dengan nama yang sama
4. Restart XAMPP Apache dan MySQL 