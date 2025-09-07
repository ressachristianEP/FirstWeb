<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
require_once 'koneksi.php';

function response($success, $message = '', $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($method === 'GET' && $action === 'list') {
    $result = $conn->query('
        SELECT t.*, m.merek, m.nama as nama_mobil 
        FROM testimoni t 
        JOIN mobil m ON t.id_mobil = m.id_mobil 
        ORDER BY t.id_testimoni DESC
    ');
    $testimonials = [];
    while ($row = $result->fetch_assoc()) {
        $testimonials[] = $row;
    }
    response(true, '', $testimonials);
}

if ($method === 'POST' && $action === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    if (!$id) response(false, 'ID tidak valid!');
    
    $result = $conn->query('DELETE FROM testimoni WHERE id_testimoni=' . $id);
    if ($result) {
        response(true, 'Testimoni berhasil dihapus!');
    } else {
        response(false, 'Gagal menghapus testimoni! ' . $conn->error);
    }
}

response(false, 'Aksi tidak valid!');
?> 