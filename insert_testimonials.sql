-- Tambah data testimoni untuk testing
-- Jalankan query ini di phpMyAdmin

-- Hapus data lama jika ada
DELETE FROM testimoni;

-- Reset auto increment
ALTER TABLE testimoni AUTO_INCREMENT = 1;

-- Tambah data testimoni baru
INSERT INTO `testimoni` (`id_mobil`, `nama`, `role`, `pesan`) VALUES
(15, 'John Doe', 'Customer', 'Mobil yang sangat nyaman dan performa yang luar biasa! Sangat puas dengan pembelian ini.'),
(15, 'Jane Smith', 'Business Owner', 'Kualitas mobil sesuai dengan harga yang dibayar. Sangat puas dengan pelayanan dan kondisi mobilnya.'),
(16, 'Mike Johnson', 'Car Enthusiast', 'Desain yang elegan dan teknologi yang canggih. Recommended untuk siapa saja yang mencari mobil premium.'),
(16, 'Sarah Wilson', 'Customer', 'Mobil yang sangat handal untuk perjalanan jauh. Konsumsi BBM yang efisien.'),
(17, 'David Brown', 'Professional Driver', 'Performanya stabil dan nyaman untuk berkendara dalam waktu lama.'),
(17, 'Lisa Anderson', 'Customer', 'Mobil yang sempurna untuk keluarga. Spacious dan aman untuk anak-anak.');

-- Verifikasi data
SELECT 
    t.id_testimoni,
    t.id_mobil,
    m.merek,
    m.nama as nama_mobil,
    t.nama as nama_testimoni,
    t.role,
    t.pesan
FROM testimoni t
JOIN mobil m ON t.id_mobil = m.id_mobil
ORDER BY t.id_mobil, t.id_testimoni; 