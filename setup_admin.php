<?php
require_once 'koneksi.php';

echo "<h2>Setup Admin Database</h2>";

// Cek apakah tabel admin sudah ada
$checkTable = $conn->query("SHOW TABLES LIKE 'admin'");
if ($checkTable->num_rows == 0) {
    echo "<p style='color: red;'>Tabel admin tidak ditemukan!</p>";
    exit;
}

// Cek apakah sudah ada data admin
$checkAdmin = $conn->query("SELECT * FROM admin");
echo "<p>Jumlah admin saat ini: " . $checkAdmin->num_rows . "</p>";

if ($checkAdmin->num_rows == 0) {
    // Tambah admin baru
    $sql = "INSERT INTO admin (nama, pasword) VALUES ('ressa@email', 'ressa123')";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Admin berhasil ditambahkan!</p>";
        echo "<p>Email: ressa@email</p>";
        echo "<p>Password: ressa123</p>";
    } else {
        echo "<p style='color: red;'>✗ Gagal menambahkan admin: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>Admin sudah ada di database:</p>";
    while ($row = $checkAdmin->fetch_assoc()) {
        echo "<p>Nama: " . htmlspecialchars($row['nama']) . "</p>";
        echo "<p>Password: " . htmlspecialchars($row['pasword']) . "</p>";
    }
    
    // Hapus admin lama dan tambah yang baru (untuk memastikan data benar)
    echo "<h3>Memperbarui data admin...</h3>";
    $conn->query("DELETE FROM admin");
    $sql = "INSERT INTO admin (nama, pasword) VALUES ('ressa@email', 'ressa123')";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Data admin berhasil diperbarui!</p>";
    } else {
        echo "<p style='color: red;'>✗ Gagal memperbarui admin: " . $conn->error . "</p>";
    }
}

// Test login
echo "<h3>Test Login:</h3>";
$testEmail = 'ressa@email';
$testPassword = 'ressa123';

$stmt = $conn->prepare("SELECT * FROM admin WHERE nama = ? AND pasword = ?");
$stmt->bind_param("ss", $testEmail, $testPassword);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✓ Login test berhasil!</p>";
} else {
    echo "<p style='color: red;'>✗ Login test gagal!</p>";
}

echo "<br><a href='login.php'>Klik di sini untuk login</a>";
?> 