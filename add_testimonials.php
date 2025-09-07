<?php
require_once 'koneksi.php';

echo "<h2>Tambah Data Testimoni</h2>";

// Cek apakah sudah ada data testimoni
$result = $conn->query("SELECT COUNT(*) as total FROM testimoni");
$count = $result->fetch_assoc()['total'];

if ($count > 0) {
    echo "✅ Sudah ada $count testimoni di database.<br>";
    echo "<a href='debug_review.php'>Lihat debug info</a><br>";
    echo "<a href='car-single.php?id=15'>Test halaman review</a><br>";
} else {
    echo "❌ Belum ada testimoni. Menambahkan data testimoni...<br>";
    
    // Data testimoni untuk ditambahkan
    $testimonials = [
        [15, 'John Doe', 'Customer', 'Mobil yang sangat nyaman dan performa yang luar biasa! Sangat puas dengan pembelian ini.'],
        [15, 'Jane Smith', 'Business Owner', 'Kualitas mobil sesuai dengan harga yang dibayar. Sangat puas dengan pelayanan dan kondisi mobilnya.'],
        [16, 'Mike Johnson', 'Car Enthusiast', 'Desain yang elegan dan teknologi yang canggih. Recommended untuk siapa saja yang mencari mobil premium.'],
        [16, 'Sarah Wilson', 'Customer', 'Mobil yang sangat handal untuk perjalanan jauh. Konsumsi BBM yang efisien.'],
        [17, 'David Brown', 'Professional Driver', 'Performanya stabil dan nyaman untuk berkendara dalam waktu lama.'],
        [17, 'Lisa Anderson', 'Customer', 'Mobil yang sempurna untuk keluarga. Spacious dan aman untuk anak-anak.']
    ];
    
    $success = 0;
    $failed = 0;
    
    foreach ($testimonials as $testimonial) {
        $id_mobil = $testimonial[0];
        $nama = $testimonial[1];
        $role = $testimonial[2];
        $pesan = $testimonial[3];
        
        // Cek apakah mobil dengan ID tersebut ada
        $mobilCheck = $conn->query("SELECT id_mobil FROM mobil WHERE id_mobil = $id_mobil");
        if ($mobilCheck && $mobilCheck->num_rows > 0) {
            $stmt = $conn->prepare("INSERT INTO testimoni (id_mobil, nama, role, pesan) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $id_mobil, $nama, $role, $pesan);
            
            if ($stmt->execute()) {
                echo "✅ Berhasil menambah testimoni untuk mobil ID $id_mobil<br>";
                $success++;
            } else {
                echo "❌ Gagal menambah testimoni untuk mobil ID $id_mobil: " . $stmt->error . "<br>";
                $failed++;
            }
        } else {
            echo "❌ Mobil dengan ID $id_mobil tidak ditemukan<br>";
            $failed++;
        }
    }
    
    echo "<br><strong>Hasil:</strong><br>";
    echo "✅ Berhasil: $success testimoni<br>";
    echo "❌ Gagal: $failed testimoni<br>";
    
    if ($success > 0) {
        echo "<br><a href='debug_review.php'>Lihat debug info</a><br>";
        echo "<a href='car-single.php?id=15'>Test halaman review</a><br>";
    }
}

$conn->close();
?> 