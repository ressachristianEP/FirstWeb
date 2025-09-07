<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin Penjual Mobil</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Set Inter font by default */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
            display: flex;
            min-height: 100vh;
        }

        /* Styling for scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .section-content {
            display: none; /* Hide all section content by default */
        }
        .section-content.active {
            display: block; /* Show the active section */
        }
        .sidebar a.active {
            background-color: #4a5568; /* Background color for active menu item */
            color: white;
        }

        /* Custom modal styling */
        .modal {
            display: none; /* Hide modal by default */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4); /* Dark transparent background */
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border: 1px solid #888;
            border-radius: 8px;
            width: 90%;
            max-width: 700px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .close-button {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 20px;
            cursor: pointer;
        }

        .close-button:hover,
        .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body class="flex bg-gray-100 min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white flex flex-col p-4 shadow-lg rounded-lg">
        <div class="text-2xl font-bold mb-8 text-center">Admin Panel</div>
        <nav class="flex-grow">
            <ul class="space-y-2">
                <li>
                    <a href="#" id="nav-dashboard" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors duration-200 active">
                        <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="#" id="nav-cars" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors duration-200">
                        <i class="fas fa-car mr-3"></i> Manajemen Mobil
                    </a>
                </li>
                <li>
                    <a href="#" id="nav-testimonials" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors duration-200">
                        <i class="fas fa-comments mr-3"></i> Testimoni
                    </a>
                </li>
            </ul>
        </nav>
        <div class="mt-8 text-center">
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200 inline-block">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow p-8">
        <!-- Dashboard Section -->
        <section id="dashboard-section" class="section-content active bg-white p-6 rounded-lg shadow-md mb-8 min-h-64">
            <h2 class="text-3xl font-bold mb-6 text-gray-800">Dashboard</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-5 rounded-lg shadow-sm flex items-center">
                    <div class="p-3 bg-blue-500 rounded-full text-white mr-4">
                        <i class="fas fa-car fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-gray-600 text-sm">Jumlah Mobil Terdaftar</div>
                        <div id="dashboard-car-count" class="text-2xl font-bold text-gray-900">0</div>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm flex items-center">
                    <div class="p-3 bg-green-500 rounded-full text-white mr-4">
                        <i class="fas fa-comments fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-gray-600 text-sm">Testimoni Diterbitkan</div>
                        <div id="dashboard-testimonial-count" class="text-2xl font-bold text-gray-900">0</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Car Management Section -->
        <section id="cars-section" class="section-content bg-white p-6 rounded-lg shadow-md mb-8 min-h-64">
            <h2 class="text-3xl font-bold mb-6 text-gray-800">Manajemen Mobil</h2>
            <div class="mb-6 flex justify-end">
                <button onclick="openCarModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200 flex items-center">
                    <i class="fas fa-plus mr-2"></i> Tambah Mobil Baru
                </button>
            </div>
            <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Merek</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mobil</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CC</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="cars-table-body" class="bg-white divide-y divide-gray-200">
                        <!-- Baris mobil akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section id="testimonials-section" class="section-content bg-white p-6 rounded-lg shadow-md mb-8 min-h-64">
            <h2 class="text-3xl font-bold mb-6 text-gray-800">Manajemen Testimoni</h2>

            <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobil</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Testimoni</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="testimonials-table-body" class="bg-white divide-y divide-gray-200">
                        <!-- Testimonial rows will be injected here by JavaScript -->
                    </tbody>
                </table>
            </div>
            <div id="no-testimonials-message" class="text-center text-gray-500 mt-4 hidden">Belum ada testimoni terdaftar.</div>
        </section>
    </main>

    <!-- Modal Form Tambah/Edit Mobil -->
    <div id="car-form-modal" class="modal">
        <div class="modal-content">
            <span class="close-button" onclick="closeCarModal()">&times;</span>
            <h3 id="car-modal-title" class="text-2xl font-bold mb-6 text-gray-800">Tambah Mobil Baru</h3>
            <form id="car-form" class="space-y-4" method="POST" enctype="multipart/form-data" action="">
                <input type="hidden" name="car_id" id="car-id">
                <div>
                    <label for="car-brand" class="block text-gray-700 text-sm font-semibold mb-2">Merek Mobil:</label>
                    <input type="text" id="car-brand" name="merek" autocomplete="off" class="shadow-sm appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Contoh: Mercedes, Ferrari" required>
                </div>
                <div>
                    <label for="car-name" class="block text-gray-700 text-sm font-semibold mb-2">Nama Mobil:</label>
                    <input type="text" id="car-name" name="nama" autocomplete="off" class="shadow-sm appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Contoh: Toyota Avanza" required>
                </div>
                <div>
                    <label for="car-cc" class="block text-gray-700 text-sm font-semibold mb-2">CC Mobil:</label>
                    <input type="number" id="car-cc" name="cc" autocomplete="off" class="shadow-sm appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Contoh: 1500" required>
                </div>
                <div>
                    <label for="car-year" class="block text-gray-700 text-sm font-semibold mb-2">Tahun Produksi:</label>
                    <input type="number" id="car-year" name="tahun" autocomplete="off" class="shadow-sm appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Contoh: 2023" min="1900" max="2099" required>
                </div>
                <div>
                    <label for="car-km" class="block text-gray-700 text-sm font-semibold mb-2">Kilometer (KM):</label>
                    <input type="number" id="car-km" name="km" autocomplete="off" class="shadow-sm appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Contoh: 50000" required>
                </div>
                <div>
                    <label for="car-description" class="block text-gray-700 text-sm font-semibold mb-2">Deskripsi Lainnya:</label>
                    <textarea id="car-description" name="deskripsi" autocomplete="off" rows="5" class="shadow-sm appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan fitur, spesifikasi, atau kondisi mobil..." required></textarea>
                </div>
                <div>
                    <label for="car-image" class="block text-gray-700 text-sm font-semibold mb-2">Gambar Mobil:</label>
                    <input type="file" id="car-image" name="gambar" autocomplete="off" accept="image/*" class="shadow-sm appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    <div id="image-preview" class="mt-4">
                        <!-- Preview gambar akan muncul di sini -->
                    </div>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" class="close-modal-btn bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200" onclick="closeCarModal()">Batal</button>
                    <button type="submit" name="add_car" id="add-car-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200">Simpan Mobil</button>
                    <button type="submit" name="edit_car" id="edit-car-btn" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200" style="display:none;">Update Mobil</button>
                </div>
            </form>
        </div>
    </div>
    <script>
// --- Tambahkan di paling atas script, sebelum fungsi openCarModal ---
        const carForm = document.getElementById('car-form');

// Modal logic
function openCarModal() {
    document.getElementById('car-form-modal').style.display = 'flex';
    document.getElementById('car-modal-title').textContent = 'Tambah Mobil Baru';
    carForm.reset();
    document.getElementById('car-id').value = '';
    document.getElementById('add-car-btn').style.display = 'inline-block';
    document.getElementById('add-car-btn').disabled = false;
    document.getElementById('edit-car-btn').style.display = 'none';
    document.getElementById('edit-car-btn').disabled = true;
    document.getElementById('image-preview').innerHTML = '';
}
function closeCarModal() {
    document.getElementById('car-form-modal').style.display = 'none';
}
function editCar(data) {
    openCarModal();
    document.getElementById('car-modal-title').textContent = 'Edit Mobil';
    document.getElementById('car-id').value = data.id_mobil;
    document.getElementById('car-brand').value = data.merek;
    document.getElementById('car-name').value = data.nama;
    document.getElementById('car-cc').value = data.cc;
    document.getElementById('car-year').value = data.tahun;
    document.getElementById('car-km').value = data.km;
    document.getElementById('car-description').value = data.deskripsi;
    document.getElementById('add-car-btn').style.display = 'none';
    document.getElementById('add-car-btn').disabled = true;
    document.getElementById('edit-car-btn').style.display = 'inline-block';
    document.getElementById('edit-car-btn').disabled = false;
    // Preview gambar lama
    if (data.gambar) {
        document.getElementById('image-preview').innerHTML = `<img src="images/${data.gambar}" alt="Preview" class="w-32 h-24 object-cover rounded-md border mb-2">`;
            } else {
        document.getElementById('image-preview').innerHTML = '';
    }
}
// Preview gambar baru saat pilih file
const carImageInput = document.getElementById('car-image');
carImageInput.addEventListener('change', function(event) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    const file = event.target.files[0];
    if (file) {
                        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-32 h-24 object-cover rounded-md border mb-2">`;
                        };
                        reader.readAsDataURL(file);
                    }
                });
// Navigasi sidebar: show/hide section
const navLinks = document.querySelectorAll('aside nav ul li a');
const sections = document.querySelectorAll('.section-content');
navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        navLinks.forEach(l => l.classList.remove('active'));
        this.classList.add('active');
        const id = this.id.replace('nav-', '') + '-section';
        sections.forEach(sec => sec.classList.remove('active'));
        document.getElementById(id).classList.add('active');
    });
});
// --- AJAX Mobil CRUD ---
async function fetchCars() {
    const res = await fetch('mobil_api.php?action=list');
    const data = await res.json();
    renderCarsTable(data.data || []);
}
function renderCarsTable(cars) {
    // Update jumlah mobil terdaftar di dashboard
    document.getElementById('dashboard-car-count').textContent = cars.length;
    const tbody = document.getElementById('cars-table-body');
    tbody.innerHTML = '';
    if (!cars.length) {
        tbody.innerHTML = `<tr><td colspan='8' class='text-center text-gray-500 py-4'>Belum ada mobil terdaftar.</td></tr>`;
        return;
    }
    cars.forEach(row => {
        tbody.innerHTML += `
        <tr>
            <td class='px-6 py-4'><img src='images/${row.gambar}' alt='${row.nama}' class='w-16 h-12 object-cover rounded-md shadow-sm'></td>
            <td class='px-6 py-4 text-sm text-gray-500'>${row.merek}</td>
            <td class='px-6 py-4 text-sm font-medium text-gray-900'>${row.nama}</td>
            <td class='px-6 py-4 text-sm text-gray-500'>${row.cc} cc</td>
            <td class='px-6 py-4 text-sm text-gray-500'>${row.tahun}</td>
            <td class='px-6 py-4 text-sm text-gray-500'>${row.km} KM</td>
            <td class='px-6 py-4 text-sm text-gray-500'>${row.deskripsi}</td>
            <td class='px-6 py-4 text-sm font-medium'>
                <button type='button' onclick='deleteCar(${row.id_mobil})' class='text-red-600 hover:text-red-900 mr-2'>Hapus</button>
                <button type='button' onclick='editCar(${JSON.stringify(row)})' class='text-blue-600 hover:text-blue-900'>Edit</button>
            </td>
        </tr>`;
    });
}
async function deleteCar(id) {
    if (!confirm('Yakin hapus?')) return;
    const form = new FormData();
    form.append('action', 'delete');
    form.append('id', id);
    const res = await fetch('mobil_api.php', { method: 'POST', body: form });
    const data = await res.json();
    alert(data.message);
    fetchCars();
}
// Notifikasi visual sederhana
document.body.insertAdjacentHTML('beforeend', '<div id="notif-msg" style="display:none;position:fixed;top:30px;right:30px;z-index:9999;padding:16px 24px;background:#38a169;color:white;font-weight:bold;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.15);transition:all .3s;min-width:200px;text-align:center;"></div>');
function showNotif(msg, success=true) {
    const notif = document.getElementById('notif-msg');
    notif.textContent = msg;
    notif.style.background = success ? '#38a169' : '#e53e3e';
    notif.style.display = 'block';
    setTimeout(()=>{notif.style.display='none';}, 2000);
}
    document.addEventListener('DOMContentLoaded', function() {
        carForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            // Pastikan hanya satu tombol yang aktif
            const isEdit = document.getElementById('car-id').value;
            const form = new FormData(carForm);
            form.append('action', isEdit ? 'edit' : 'add');
            const res = await fetch('mobil_api.php', { method: 'POST', body: form });
            const data = await res.json();
            showNotif(data.message, data.success);
            if (data.success) {
                carForm.reset();
                document.getElementById('image-preview').innerHTML = '';
                closeCarModal();
                fetchCars();
            }
        });
        
        // Inisialisasi tabel mobil dan testimoni saat load
        document.getElementById('dashboard-section').classList.add('active');
        document.getElementById('nav-dashboard').classList.add('active');
        fetchCars();
        fetchTestimonials();
    });

    // --- AJAX Testimoni CRUD ---
    async function fetchTestimonials() {
        const res = await fetch('testimoni_api.php?action=list');
        const data = await res.json();
        renderTestimonialsTable(data.data || []);
        updateDashboardTestimonialCount(data.data || []);
    }

    function renderTestimonialsTable(testimonials) {
        const tbody = document.getElementById('testimonials-table-body');
        const noMessage = document.getElementById('no-testimonials-message');
        
        tbody.innerHTML = '';
        
        if (!testimonials.length) {
            noMessage.classList.remove('hidden');
            return;
        }
        
        noMessage.classList.add('hidden');
        
        testimonials.forEach(testimonial => {
            tbody.innerHTML += `
            <tr>
                <td class='px-6 py-4 text-sm font-medium text-gray-900'>
                    ${testimonial.merek} ${testimonial.nama_mobil}
                </td>
                <td class='px-6 py-4 text-sm text-gray-900'>${testimonial.nama}</td>
                <td class='px-6 py-4 text-sm text-gray-500'>${testimonial.role || 'Customer'}</td>
                <td class='px-6 py-4 text-sm text-gray-500 max-w-xs truncate'>
                    ${testimonial.pesan.length > 100 ? testimonial.pesan.substring(0, 100) + '...' : testimonial.pesan}
                </td>
                <td class='px-6 py-4 text-sm font-medium'>
                    <button type='button' onclick='deleteTestimonial(${testimonial.id_testimoni})' class='text-red-600 hover:text-red-900'>Hapus</button>
                </td>
            </tr>`;
        });
    }

    function updateDashboardTestimonialCount(testimonials) {
        document.getElementById('dashboard-testimonial-count').textContent = testimonials.length;
    }

    async function deleteTestimonial(id) {
        if (!confirm('Yakin hapus testimoni ini?')) return;
        
        const form = new FormData();
        form.append('action', 'delete');
        form.append('id', id);
        
        const res = await fetch('testimoni_api.php', { method: 'POST', body: form });
        const data = await res.json();
        
        showNotif(data.message, data.success);
        if (data.success) {
            fetchTestimonials();
        }
    }
    </script>
</body>
</html>
