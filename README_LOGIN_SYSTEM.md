# Sistem Login Admin MotorsCars

## Overview
Sistem login admin yang terintegrasi dengan database MySQL untuk mengelola website MotorsCars.

## Fitur
- ✅ Login dengan email dan password
- ✅ Session management
- ✅ Proteksi halaman admin
- ✅ Logout functionality
- ✅ Toggle password visibility
- ✅ Error handling
- ✅ Responsive design

## File yang Terlibat

### 1. `login.php`
- Halaman login utama
- Form login dengan validasi
- Session management
- Redirect ke admin panel setelah login berhasil

### 2. `admin.php`
- Panel admin yang diproteksi
- Cek session login
- Redirect ke login jika belum login

### 3. `logout.php`
- Script untuk logout
- Hapus session
- Redirect ke login

### 4. `setup_admin.php`
- Script untuk setup admin di database
- Test login functionality
- Verifikasi data admin

## Database Setup

### Tabel Admin
```sql
CREATE TABLE `admin` (
  `nama` varchar(255) NOT NULL,
  `pasword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

### Data Admin Default
- **Email/Username**: `ressa@email`
- **Password**: `ressa123`

## Cara Penggunaan

### 1. Setup Database
1. Jalankan `setup_admin.php` di browser untuk menambahkan admin
2. Atau jalankan query SQL manual:
```sql
INSERT INTO admin (nama, pasword) VALUES ('ressa@email', 'ressa123');
```

### 2. Login
1. Buka `login.php`
2. Masukkan email: `ressa@email`
3. Masukkan password: `ressa123`
4. Klik "Sign In"

### 3. Akses Admin Panel
- Setelah login berhasil, akan diarahkan ke `admin.php`
- Panel admin memiliki fitur manajemen mobil dan testimoni

### 4. Logout
- Klik tombol "Logout" di sidebar admin panel
- Atau akses langsung `logout.php`

## Security Features

### Session Management
- Session dimulai di setiap halaman yang memerlukan autentikasi
- Session disimpan dengan key `admin_logged_in`
- Session dihapus saat logout

### Input Validation
- Prepared statements untuk mencegah SQL injection
- HTML escaping untuk mencegah XSS
- Validasi input tidak kosong

### Access Control
- Redirect otomatis ke login jika belum autentikasi
- Redirect otomatis ke admin panel jika sudah login

## Troubleshooting

### Login Gagal
1. Pastikan database terhubung dengan benar
2. Cek apakah data admin sudah ada di database
3. Jalankan `setup_admin.php` untuk verifikasi

### Session Error
1. Pastikan PHP session sudah aktif
2. Cek permission folder untuk session storage
3. Restart web server jika diperlukan

### Database Error
1. Cek koneksi database di `koneksi.php`
2. Pastikan tabel `admin` sudah dibuat
3. Verifikasi struktur tabel sesuai

## Notes
- Password disimpan dalam plain text (untuk development)
- Untuk production, gunakan password hashing (bcrypt, argon2)
- Tambahkan rate limiting untuk mencegah brute force
- Implementasikan CSRF protection untuk form login 