-- Perbaikan tabel testimoni untuk sistem review
-- Jalankan query ini di phpMyAdmin atau MySQL client

-- 1. Ubah kolom id_mobil menjadi NOT NULL
ALTER TABLE `testimoni` MODIFY `id_mobil` int(11) NOT NULL;

-- 2. Tambah index untuk performa query
ALTER TABLE `testimoni` ADD KEY `id_mobil` (`id_mobil`);

-- 3. Tambah foreign key constraint
ALTER TABLE `testimoni` ADD CONSTRAINT `testimoni_ibfk_1` FOREIGN KEY (`id_mobil`) REFERENCES `mobil` (`id_mobil`) ON DELETE CASCADE;

-- 4. Tambah data testimoni contoh untuk mobil yang ada
INSERT INTO `testimoni` (`id_mobil`, `nama`, `role`, `pesan`) VALUES
(15, 'John Doe', 'Customer', 'Mobil yang sangat nyaman dan performa yang luar biasa! Sangat puas dengan pembelian ini.'),
(15, 'Jane Smith', 'Business Owner', 'Kualitas mobil sesuai dengan harga yang dibayar. Sangat puas dengan pelayanan dan kondisi mobilnya.'),
(16, 'Mike Johnson', 'Car Enthusiast', 'Desain yang elegan dan teknologi yang canggih. Recommended untuk siapa saja yang mencari mobil premium.'),
(16, 'Sarah Wilson', 'Customer', 'Mobil yang sangat handal untuk perjalanan jauh. Konsumsi BBM yang efisien.'),
(17, 'David Brown', 'Professional Driver', 'Performanya stabil dan nyaman untuk berkendara dalam waktu lama.'),
(17, 'Lisa Anderson', 'Customer', 'Mobil yang sempurna untuk keluarga. Spacious dan aman untuk anak-anak.'); 