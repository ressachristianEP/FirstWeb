<?php
session_start();
require_once 'koneksi.php';

echo "<h2>Test Login System</h2>";

// Test 1: Cek koneksi database
echo "<h3>1. Test Koneksi Database</h3>";
if ($conn->connect_error) {
    echo "<p style='color: red;'>✗ Koneksi gagal: " . $conn->connect_error . "</p>";
    exit;
} else {
    echo "<p style='color: green;'>✓ Koneksi berhasil</p>";
}

// Test 2: Cek tabel admin
echo "<h3>2. Test Tabel Admin</h3>";
$result = $conn->query("SELECT * FROM admin");
if ($result->num_rows == 0) {
    echo "<p style='color: red;'>✗ Tidak ada data admin</p>";
    // Tambah data admin
    $conn->query("INSERT INTO admin (nama, pasword) VALUES ('ressa@email', 'ressa123')");
    echo "<p style='color: green;'>✓ Data admin ditambahkan</p>";
    $result = $conn->query("SELECT * FROM admin");
} else {
    echo "<p style='color: green;'>✓ Ada " . $result->num_rows . " data admin</p>";
}

// Test 3: Tampilkan data admin
echo "<h3>3. Data Admin</h3>";
while ($row = $result->fetch_assoc()) {
    echo "<p>Nama: " . htmlspecialchars($row['nama']) . "</p>";
    echo "<p>Password: " . htmlspecialchars($row['pasword']) . "</p>";
}

// Test 4: Test query login
echo "<h3>4. Test Query Login</h3>";
$email = 'ressa@email';
$password = 'ressa123';

$stmt = $conn->prepare("SELECT * FROM admin WHERE nama = ? AND pasword = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$loginResult = $stmt->get_result();

if ($loginResult->num_rows > 0) {
    echo "<p style='color: green;'>✓ Query login berhasil!</p>";
    $admin = $loginResult->fetch_assoc();
    echo "<p>Admin ditemukan: " . htmlspecialchars($admin['nama']) . "</p>";
} else {
    echo "<p style='color: red;'>✗ Query login gagal!</p>";
}

// Test 5: Simulasi login
echo "<h3>5. Simulasi Login</h3>";
if ($loginResult->num_rows > 0) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_name'] = $admin['nama'];
    echo "<p style='color: green;'>✓ Session dibuat</p>";
    echo "<p>Session admin_logged_in: " . ($_SESSION['admin_logged_in'] ? 'true' : 'false') . "</p>";
    echo "<p>Session admin_name: " . $_SESSION['admin_name'] . "</p>";
} else {
    echo "<p style='color: red;'>✗ Tidak bisa membuat session</p>";
}

echo "<br><a href='login.php'>Klik di sini untuk login</a>";
echo "<br><a href='debug_login.php'>Klik di sini untuk debug lengkap</a>";
?> 