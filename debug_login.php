<?php
require_once 'koneksi.php';

echo "<h2>Debug Login System</h2>";

// Cek koneksi database
if ($conn->connect_error) {
    echo "<p style='color: red;'>Database connection failed: " . $conn->connect_error . "</p>";
    exit;
} else {
    echo "<p style='color: green;'>✓ Database connection successful</p>";
}

// Cek tabel admin
$checkTable = $conn->query("SHOW TABLES LIKE 'admin'");
if ($checkTable->num_rows == 0) {
    echo "<p style='color: red;'>✗ Tabel admin tidak ditemukan!</p>";
    exit;
} else {
    echo "<p style='color: green;'>✓ Tabel admin ditemukan</p>";
}

// Tampilkan struktur tabel
echo "<h3>Struktur Tabel Admin:</h3>";
$structure = $conn->query("DESCRIBE admin");
echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $structure->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Tampilkan semua data admin
echo "<h3>Data Admin di Database:</h3>";
$adminData = $conn->query("SELECT * FROM admin");
if ($adminData->num_rows == 0) {
    echo "<p style='color: red;'>✗ Tidak ada data admin di database</p>";
    
    // Tambah admin baru
    echo "<h3>Menambahkan Admin Baru...</h3>";
    $sql = "INSERT INTO admin (nama, pasword) VALUES ('ressa@email', 'ressa123')";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Admin berhasil ditambahkan!</p>";
        $adminData = $conn->query("SELECT * FROM admin");
    } else {
        echo "<p style='color: red;'>✗ Gagal menambahkan admin: " . $conn->error . "</p>";
    }
}

if ($adminData->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Nama</th><th>Password</th></tr>";
    while ($row = $adminData->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['pasword']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Test query login
echo "<h3>Test Query Login:</h3>";
$testEmail = 'ressa@email';
$testPassword = 'ressa123';

echo "<p>Testing with:</p>";
echo "<ul>";
echo "<li>Email: $testEmail</li>";
echo "<li>Password: $testPassword</li>";
echo "</ul>";

$stmt = $conn->prepare("SELECT * FROM admin WHERE nama = ? AND pasword = ?");
$stmt->bind_param("ss", $testEmail, $testPassword);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✓ Login test berhasil! Ditemukan " . $result->num_rows . " record</p>";
    $admin = $result->fetch_assoc();
    echo "<p>Data admin: " . htmlspecialchars($admin['nama']) . "</p>";
} else {
    echo "<p style='color: red;'>✗ Login test gagal! Tidak ada record yang cocok</p>";
    
    // Debug: cek satu per satu
    echo "<h4>Debug Query:</h4>";
    
    // Cek berdasarkan nama saja
    $stmt2 = $conn->prepare("SELECT * FROM admin WHERE nama = ?");
    $stmt2->bind_param("s", $testEmail);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    echo "<p>Query nama='$testEmail': " . $result2->num_rows . " record(s)</p>";
    
    // Cek berdasarkan password saja
    $stmt3 = $conn->prepare("SELECT * FROM admin WHERE pasword = ?");
    $stmt3->bind_param("s", $testPassword);
    $stmt3->execute();
    $result3 = $stmt3->get_result();
    echo "<p>Query password='$testPassword': " . $result3->num_rows . " record(s)</p>";
}

echo "<br><a href='login.php'>Klik di sini untuk login</a>";
?> 