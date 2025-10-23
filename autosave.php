<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id    = isset($data['id']) ? intval($data['id']) : 0;
$field = isset($data['field']) ? $data['field'] : '';
$value = isset($data['value']) ? $data['value'] : '';

$allowed = ['nama_pembuat', 'nik', 'tgl_lahir', 'alamat', 'dokumen', 'status_persyaratan', 'status_proses', 'no_wa'];
if (!in_array($field, $allowed)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Field tidak valid']);
    exit;
}

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    exit;
}

// Validasi tanggal jika field tgl_lahir
if ($field === 'tgl_lahir') {
    $date = date_create($value);
    if (!$date) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Format tanggal tidak valid']);
        exit;
    }
    $value = $date->format('Y-m-d');
}

$stmt = $conn->prepare("UPDATE berkas SET $field = ? WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan query']);
    exit;
}

$stmt->bind_param("si", $value, $id);
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => "Data berhasil disimpan"]);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data']);
}
