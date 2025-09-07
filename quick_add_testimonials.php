<!DOCTYPE html>
<html>
<head>
    <title>Tambah Testimoni</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        .box { border: 1px solid #ccc; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Tambah Data Testimoni</h1>
    
    <?php
    require_once 'koneksi.php';
    
    // Cek koneksi
    if ($conn->connect_error) {
        echo "<div class='error'>❌ Koneksi database gagal: " . $conn->connect_error . "</div>";
        exit;
    }
    
    echo "<div class='success'>✅ Koneksi database berhasil</div>";
    
    // Cek data mobil yang ada
    echo "<div class='box'>";
    echo "<h3>Data Mobil yang Tersedia:</h3>";
    $mobilResult = $conn->query("SELECT id_mobil, merek, nama FROM mobil ORDER BY id_mobil");
    if ($mobilResult && $mobilResult->num_rows > 0) {
        while ($mobil = $mobilResult->fetch_assoc()) {
            echo "- ID: " . $mobil['id_mobil'] . " | " . $mobil['merek'] . " " . $mobil['nama'] . "<br>";
        }
    } else {
        echo "❌ Tidak ada data mobil";
    }
    echo "</div>";
    
    // Cek data testimoni yang ada
    echo "<div class='box'>";
    echo "<h3>Data Testimoni yang Ada:</h3>";
    $testimoniResult = $conn->query("SELECT COUNT(*) as total FROM testimoni");
    $count = $testimoniResult->fetch_assoc()['total'];
    echo "Total testimoni: $count<br>";
    
    if ($count > 0) {
        $detailResult = $conn->query("SELECT t.*, m.nama as nama_mobil FROM testimoni t JOIN mobil m ON t.id_mobil = m.id_mobil ORDER BY t.id_mobil");
        while ($testimoni = $detailResult->fetch_assoc()) {
            echo "- Mobil: " . $testimoni['nama_mobil'] . " | Nama: " . $testimoni['nama'] . " | Role: " . $testimoni['role'] . "<br>";
        }
    }
    echo "</div>";
    
    // Jika belum ada testimoni, tambahkan
    if ($count == 0) {
        echo "<div class='info'>";
        echo "<h3>Menambahkan Data Testimoni...</h3>";
        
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
            
            $stmt = $conn->prepare("INSERT INTO testimoni (id_mobil, nama, role, pesan) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $id_mobil, $nama, $role, $pesan);
            
            if ($stmt->execute()) {
                echo "✅ Berhasil menambah testimoni untuk mobil ID $id_mobil<br>";
                $success++;
            } else {
                echo "❌ Gagal menambah testimoni untuk mobil ID $id_mobil: " . $stmt->error . "<br>";
                $failed++;
            }
        }
        
        echo "<br><strong>Hasil:</strong><br>";
        echo "✅ Berhasil: $success testimoni<br>";
        echo "❌ Gagal: $failed testimoni<br>";
        echo "</div>";
        
        if ($success > 0) {
            echo "<div class='success'>";
            echo "<h3>🎉 Data testimoni berhasil ditambahkan!</h3>";
            echo "<p>Sekarang Anda bisa test halaman review:</p>";
            echo "<ul>";
            echo "<li><a href='car-single.php?id=15' target='_blank'>Test Mobil ID 15</a></li>";
            echo "<li><a href='car-single.php?id=16' target='_blank'>Test Mobil ID 16</a></li>";
            echo "<li><a href='car-single.php?id=17' target='_blank'>Test Mobil ID 17</a></li>";
            echo "</ul>";
            echo "</div>";
        }
    } else {
        echo "<div class='success'>";
        echo "<h3>✅ Data testimoni sudah ada!</h3>";
        echo "<p>Test halaman review:</p>";
        echo "<ul>";
        echo "<li><a href='car-single.php?id=15' target='_blank'>Test Mobil ID 15</a></li>";
        echo "<li><a href='car-single.php?id=16' target='_blank'>Test Mobil ID 16</a></li>";
        echo "<li><a href='car-single.php?id=17' target='_blank'>Test Mobil ID 17</a></li>";
        echo "</ul>";
        echo "</div>";
    }
    
    $conn->close();
    ?>
</body>
</html> 