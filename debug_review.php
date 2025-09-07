<?php
require_once 'koneksi.php';

echo "<h2>Debug Sistem Review</h2>";

// Debug 1: Cek koneksi
echo "<h3>1. Koneksi Database</h3>";
if ($conn->connect_error) {
    echo "❌ Koneksi gagal: " . $conn->connect_error;
    exit;
} else {
    echo "✅ Koneksi berhasil<br>";
}

// Debug 2: Cek tabel testimoni
echo "<h3>2. Struktur Tabel Testimoni</h3>";
$result = $conn->query("DESCRIBE testimoni");
if ($result) {
    echo "Struktur tabel testimoni:<br>";
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['Field'] . " | " . $row['Type'] . " | " . $row['Null'] . " | " . $row['Key'] . "<br>";
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Debug 3: Cek data testimoni
echo "<h3>3. Data Testimoni</h3>";
$result = $conn->query("SELECT * FROM testimoni");
if ($result) {
    $count = $result->num_rows;
    echo "Total testimoni: $count<br>";
    
    if ($count > 0) {
        echo "Data testimoni:<br>";
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id_testimoni'] . " | Mobil ID: " . $row['id_mobil'] . " | Nama: " . $row['nama'] . " | Role: " . $row['role'] . "<br>";
        }
    } else {
        echo "❌ Tidak ada data testimoni!<br>";
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Debug 4: Cek data mobil
echo "<h3>4. Data Mobil</h3>";
$result = $conn->query("SELECT id_mobil, merek, nama FROM mobil");
if ($result) {
    $count = $result->num_rows;
    echo "Total mobil: $count<br>";
    
    if ($count > 0) {
        echo "Data mobil:<br>";
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id_mobil'] . " | " . $row['merek'] . " " . $row['nama'] . "<br>";
        }
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Debug 5: Test query review untuk mobil tertentu
echo "<h3>5. Test Query Review</h3>";
$testIds = [15, 16, 17];
foreach ($testIds as $id) {
    echo "<h4>Test untuk mobil ID: $id</h4>";
    
    // Cek apakah mobil ada
    $mobilResult = $conn->query("SELECT * FROM mobil WHERE id_mobil = $id");
    if ($mobilResult && $mobilResult->num_rows > 0) {
        $mobil = $mobilResult->fetch_assoc();
        echo "✅ Mobil ditemukan: " . $mobil['merek'] . " " . $mobil['nama'] . "<br>";
        
        // Cek testimoni untuk mobil ini
        $reviewResult = $conn->query("SELECT * FROM testimoni WHERE id_mobil = $id");
        if ($reviewResult) {
            $reviewCount = $reviewResult->num_rows;
            echo "Testimoni untuk mobil ID $id: $reviewCount ditemukan<br>";
            
            if ($reviewCount > 0) {
                while ($review = $reviewResult->fetch_assoc()) {
                    echo "- Nama: " . $review['nama'] . " | Role: " . $review['role'] . " | Pesan: " . substr($review['pesan'], 0, 30) . "...<br>";
                }
            } else {
                echo "❌ Tidak ada testimoni untuk mobil ID $id<br>";
            }
        } else {
            echo "❌ Error query testimoni: " . $conn->error . "<br>";
        }
    } else {
        echo "❌ Mobil dengan ID $id tidak ditemukan<br>";
    }
}

// Debug 6: Test query yang sama dengan car-single.php
echo "<h3>6. Test Query Sama dengan car-single.php</h3>";
$id = 15; // Test dengan ID 15
echo "Query: SELECT * FROM testimoni WHERE id_mobil = $id<br>";

$reviewResult = $conn->query("SELECT * FROM testimoni WHERE id_mobil = $id");
if ($reviewResult) {
    $count = $reviewResult->num_rows;
    echo "Hasil: $count testimoni ditemukan<br>";
    
    if ($count > 0) {
        echo "Data:<br>";
        while ($review = $reviewResult->fetch_assoc()) {
            echo "- Nama: " . $review['nama'] . "<br>";
            echo "- Role: " . $review['role'] . "<br>";
            echo "- Pesan: " . $review['pesan'] . "<br>";
            echo "<hr>";
        }
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Debug 7: Cek apakah ada data testimoni yang tidak terhubung
echo "<h3>7. Testimoni Tanpa Mobil</h3>";
$result = $conn->query("SELECT t.* FROM testimoni t LEFT JOIN mobil m ON t.id_mobil = m.id_mobil WHERE m.id_mobil IS NULL");
if ($result && $result->num_rows > 0) {
    echo "❌ Ada testimoni yang tidak terhubung ke mobil:<br>";
    while ($row = $result->fetch_assoc()) {
        echo "- ID: " . $row['id_testimoni'] . " | Mobil ID: " . $row['id_mobil'] . " | Nama: " . $row['nama'] . "<br>";
    }
} else {
    echo "✅ Semua testimoni terhubung ke mobil yang ada<br>";
}

$conn->close();
?> 