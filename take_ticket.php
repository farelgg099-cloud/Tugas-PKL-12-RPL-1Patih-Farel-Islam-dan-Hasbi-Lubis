<?php
session_start();
require 'dbpdo.php';
header('Content-Type: application/json; charset=utf-8');

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Belum login']);
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Cek apakah user sudah punya antrean
$stmt = $pdo->prepare("SELECT id FROM queue WHERE user_id = ? AND status IN ('waiting', 'serving')");
$stmt->execute([$user_id]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Kamu sudah punya nomor antrean!']);
    exit;
}

// Ambil nomor antrean terakhir
$stmt = $pdo->prepare("SELECT MAX(ticket_number) AS last_ticket FROM queue");
$stmt->execute();
$last = $stmt->fetchColumn();
$next = $last ? $last + 1 : 1;

// Simpan antrean baru
$stmt = $pdo->prepare("INSERT INTO queue (user_id, name, ticket_number, status) VALUES (?, ?, ?, 'waiting')");
$stmt->execute([$user_id, $username, $next]);

echo json_encode([
    'success' => true,
    'ticket_number' => $next
]);
?>
