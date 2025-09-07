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
    $result = $conn->query('SELECT * FROM mobil ORDER BY id_mobil DESC');
    $cars = [];
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
    response(true, '', $cars);
}

if ($method === 'POST' && $action === 'add') {
    $merek = $_POST['merek'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $cc = intval($_POST['cc'] ?? 0);
    $tahun = intval($_POST['tahun'] ?? 0);
    $km = intval($_POST['km'] ?? 0);
    $deskripsi = $_POST['deskripsi'] ?? '';
    if (!$merek || !$nama || !$cc || !$tahun || !$km || !$deskripsi) {
        response(false, 'Semua field wajib diisi!');
    }
    if (!isset($_FILES['gambar']) || !$_FILES['gambar']['name']) {
        response(false, 'Gambar wajib diupload!');
    }
    $gambarName = time() . '_' . basename($_FILES['gambar']['name']);
    $gambarTmp = $_FILES['gambar']['tmp_name'];
    $targetDir = 'images/';
    $targetFile = $targetDir . $gambarName;
    if (!move_uploaded_file($gambarTmp, $targetFile)) {
        response(false, 'Upload gambar gagal!');
    }
    $stmt = $conn->prepare('INSERT INTO mobil (merek, nama, cc, tahun, km, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)');
    if (!$stmt) response(false, 'Query error: ' . $conn->error);
    $stmt->bind_param('ssiisss', $merek, $nama, $cc, $tahun, $km, $deskripsi, $gambarName);
    if ($stmt->execute()) {
        response(true, 'Mobil berhasil ditambahkan!');
    } else {
        @unlink($targetFile);
        response(false, 'Gagal menambah mobil! ' . $conn->error);
    }
}

if ($method === 'POST' && $action === 'edit') {
    $id = intval($_POST['car_id'] ?? 0);
    $merek = $_POST['merek'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $cc = intval($_POST['cc'] ?? 0);
    $tahun = intval($_POST['tahun'] ?? 0);
    $km = intval($_POST['km'] ?? 0);
    $deskripsi = $_POST['deskripsi'] ?? '';
    if (!$id || !$merek || !$nama || !$cc || !$tahun || !$km || !$deskripsi) {
        response(false, 'Semua field wajib diisi!');
    }
    $gambarName = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['name']) {
        $res = $conn->query('SELECT gambar FROM mobil WHERE id_mobil=' . $id);
        if ($res && $row = $res->fetch_assoc()) {
            @unlink('images/' . $row['gambar']);
        }
        $gambarName = time() . '_' . basename($_FILES['gambar']['name']);
        $gambarTmp = $_FILES['gambar']['tmp_name'];
        $targetDir = 'images/';
        $targetFile = $targetDir . $gambarName;
        if (!move_uploaded_file($gambarTmp, $targetFile)) {
            response(false, 'Upload gambar gagal!');
        }
        $sql = 'UPDATE mobil SET merek=?, nama=?, cc=?, tahun=?, km=?, deskripsi=?, gambar=? WHERE id_mobil=?';
        $stmt = $conn->prepare($sql);
        if (!$stmt) response(false, 'Query error: ' . $conn->error);
        $stmt->bind_param('ssiisssi', $merek, $nama, $cc, $tahun, $km, $deskripsi, $gambarName, $id);
    } else {
        $sql = 'UPDATE mobil SET merek=?, nama=?, cc=?, tahun=?, km=?, deskripsi=? WHERE id_mobil=?';
        $stmt = $conn->prepare($sql);
        if (!$stmt) response(false, 'Query error: ' . $conn->error);
        $stmt->bind_param('ssiissi', $merek, $nama, $cc, $tahun, $km, $deskripsi, $id);
    }
    if ($stmt->execute()) {
        response(true, 'Mobil berhasil diupdate!');
    } else {
        response(false, 'Gagal update mobil! ' . $conn->error);
    }
}

if ($method === 'POST' && $action === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    if (!$id) response(false, 'ID tidak valid!');
    $res = $conn->query('SELECT gambar FROM mobil WHERE id_mobil=' . $id);
    if ($res && $row = $res->fetch_assoc()) {
        @unlink('images/' . $row['gambar']);
    }
    $conn->query('DELETE FROM mobil WHERE id_mobil=' . $id);
    response(true, 'Mobil berhasil dihapus!');
}

response(false, 'Aksi tidak valid!'); 