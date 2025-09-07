<!DOCTYPE html>
<html>
<head>
    <title>Test Admin Testimonials</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        .box { border: 1px solid #ccc; padding: 10px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; margin: 2px; cursor: pointer; }
        .btn-danger { background: #dc3545; color: white; border: none; }
    </style>
</head>
<body>
    <h1>Test Sistem Testimoni Admin</h1>
    
    <?php
    require_once 'koneksi.php';
    
    // Test 1: Cek koneksi
    echo "<div class='box'>";
    echo "<h3>1. Test Koneksi Database</h3>";
    if ($conn->connect_error) {
        echo "<div class='error'>❌ Koneksi gagal: " . $conn->connect_error . "</div>";
    } else {
        echo "<div class='success'>✅ Koneksi berhasil</div>";
    }
    echo "</div>";
    
    // Test 2: Cek data testimoni dengan join mobil
    echo "<div class='box'>";
    echo "<h3>2. Data Testimoni dengan Info Mobil</h3>";
    $result = $conn->query("
        SELECT t.*, m.merek, m.nama as nama_mobil 
        FROM testimoni t 
        JOIN mobil m ON t.id_mobil = m.id_mobil 
        ORDER BY t.id_testimoni DESC
    ");
    
    if ($result && $result->num_rows > 0) {
        echo "<div class='success'>✅ Ditemukan " . $result->num_rows . " testimoni</div>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Mobil</th><th>Nama</th><th>Role</th><th>Pesan</th><th>Aksi</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_testimoni'] . "</td>";
            echo "<td>" . $row['merek'] . " " . $row['nama_mobil'] . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . ($row['role'] ?: 'Customer') . "</td>";
            echo "<td>" . substr($row['pesan'], 0, 50) . "...</td>";
            echo "<td><button class='btn btn-danger' onclick='deleteTestimonial(" . $row['id_testimoni'] . ")'>Hapus</button></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='error'>❌ Tidak ada data testimoni</div>";
    }
    echo "</div>";
    
    // Test 3: Test API
    echo "<div class='box'>";
    echo "<h3>3. Test API Testimoni</h3>";
    echo "<button onclick='testAPI()' class='btn' style='background:#007bff;color:white;border:none;'>Test API List</button>";
    echo "<div id='api-result'></div>";
    echo "</div>";
    
    // Test 4: Link ke admin
    echo "<div class='box'>";
    echo "<h3>4. Link ke Admin Panel</h3>";
    echo "<a href='admin.php' target='_blank' style='background:#28a745;color:white;padding:10px;text-decoration:none;border-radius:5px;'>Buka Admin Panel</a>";
    echo "</div>";
    
    $conn->close();
    ?>
    
    <script>
    async function testAPI() {
        try {
            const response = await fetch('testimoni_api.php?action=list');
            const data = await response.json();
            
            const resultDiv = document.getElementById('api-result');
            if (data.success) {
                resultDiv.innerHTML = `<div class='success'>✅ API berfungsi! Ditemukan ${data.data.length} testimoni</div>`;
            } else {
                resultDiv.innerHTML = `<div class='error'>❌ API error: ${data.message}</div>`;
            }
        } catch (error) {
            document.getElementById('api-result').innerHTML = `<div class='error'>❌ Error: ${error.message}</div>`;
        }
    }
    
    async function deleteTestimonial(id) {
        if (!confirm('Yakin hapus testimoni ID ' + id + '?')) return;
        
        try {
            const form = new FormData();
            form.append('action', 'delete');
            form.append('id', id);
            
            const response = await fetch('testimoni_api.php', { method: 'POST', body: form });
            const data = await response.json();
            
            if (data.success) {
                alert('✅ ' + data.message);
                location.reload();
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Error: ' + error.message);
        }
    }
    </script>
</body>
</html> 