<?php
// Test sederhana untuk car-single.php
echo "<h2>Test car-single.php</h2>";

// Simulasi parameter yang diterima
$_GET['id'] = 16;

// Include koneksi
require_once 'koneksi.php';

// Simulasi kode dari car-single.php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
echo "Mobil ID: $id<br>";

// Test query mobil
$sql = "SELECT * FROM mobil WHERE id_mobil=$id";
$result = $conn->query($sql);
if (!$result || $result->num_rows === 0) {
    echo "❌ Mobil tidak ditemukan<br>";
    exit;
}
$row = $result->fetch_assoc();
echo "✅ Mobil ditemukan: " . $row['merek'] . " " . $row['nama'] . "<br>";

// Test query testimoni
$reviewResult = $conn->query("SELECT * FROM testimoni WHERE id_mobil = $id");
if ($reviewResult) {
    $count = $reviewResult->num_rows;
    echo "✅ Query testimoni berhasil. Jumlah: $count<br>";
    
    if ($count > 0) {
        echo "Data testimoni:<br>";
        while ($review = $reviewResult->fetch_assoc()) {
            echo "- Nama: " . $review['nama'] . " | Role: " . $review['role'] . "<br>";
        }
    } else {
        echo "❌ Tidak ada testimoni untuk mobil ini<br>";
    }
} else {
    echo "❌ Error query testimoni: " . $conn->error . "<br>";
}

$conn->close();
?> 