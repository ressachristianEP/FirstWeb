<?php
require_once 'koneksi.php';

echo "<h2>Test Sistem Review</h2>";

// Test 1: Cek koneksi database
echo "<h3>1. Test Koneksi Database</h3>";
if ($conn->connect_error) {
    echo "❌ Koneksi gagal: " . $conn->connect_error;
} else {
    echo "✅ Koneksi database berhasil<br>";
}

// Test 2: Cek tabel mobil
echo "<h3>2. Test Tabel Mobil</h3>";
$result = $conn->query("SELECT COUNT(*) as total FROM mobil");
if ($result) {
    $row = $result->fetch_assoc();
    echo "✅ Tabel mobil ada, total: " . $row['total'] . " mobil<br>";
    
    // Tampilkan daftar mobil
    $mobilResult = $conn->query("SELECT id_mobil, merek, nama FROM mobil LIMIT 5");
    echo "Daftar mobil:<br>";
    while ($mobil = $mobilResult->fetch_assoc()) {
        echo "- ID: " . $mobil['id_mobil'] . " | " . $mobil['merek'] . " " . $mobil['nama'] . "<br>";
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Test 3: Cek tabel testimoni
echo "<h3>3. Test Tabel Testimoni</h3>";
$result = $conn->query("SELECT COUNT(*) as total FROM testimoni");
if ($result) {
    $row = $result->fetch_assoc();
    echo "✅ Tabel testimoni ada, total: " . $row['total'] . " testimoni<br>";
    
    // Tampilkan daftar testimoni
    $testimoniResult = $conn->query("SELECT t.*, m.nama as nama_mobil FROM testimoni t JOIN mobil m ON t.id_mobil = m.id_mobil LIMIT 5");
    echo "Daftar testimoni:<br>";
    while ($testimoni = $testimoniResult->fetch_assoc()) {
        echo "- Mobil: " . $testimoni['nama_mobil'] . " | Nama: " . $testimoni['nama'] . " | Role: " . $testimoni['role'] . "<br>";
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Test 4: Test query review untuk mobil tertentu
echo "<h3>4. Test Query Review</h3>";
$testId = 15; // ID mobil untuk test
$reviewResult = $conn->query("SELECT * FROM testimoni WHERE id_mobil = $testId");
if ($reviewResult) {
    $count = $reviewResult->num_rows;
    echo "✅ Query review untuk mobil ID $testId: $count testimoni ditemukan<br>";
    
    if ($count > 0) {
        echo "Detail testimoni:<br>";
        while ($review = $reviewResult->fetch_assoc()) {
            echo "- Nama: " . $review['nama'] . " | Role: " . $review['role'] . " | Pesan: " . substr($review['pesan'], 0, 50) . "...<br>";
        }
    }
} else {
    echo "❌ Error query review: " . $conn->error . "<br>";
}

// Test 5: Link test
echo "<h3>5. Link Test</h3>";
echo "✅ <a href='car-single.php?id=15' target='_blank'>Test car-single.php?id=15</a><br>";
echo "✅ <a href='car-single.php?id=16' target='_blank'>Test car-single.php?id=16</a><br>";
echo "✅ <a href='car-single.php?id=17' target='_blank'>Test car-single.php?id=17</a><br>";

echo "<h3>6. Instruksi Test</h3>";
echo "1. Klik link di atas untuk membuka halaman detail mobil<br>";
echo "2. Klik tab 'Review' di halaman tersebut<br>";
echo "3. Seharusnya muncul testimoni untuk mobil tersebut<br>";
echo "4. Jika tidak ada testimoni, akan muncul pesan 'Belum ada review.'<br>";

$conn->close();
?> 