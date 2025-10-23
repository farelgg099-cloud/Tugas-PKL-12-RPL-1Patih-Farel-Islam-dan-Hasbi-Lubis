<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Harus login']);
  exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah user sudah punya tiket aktif
$stmt = $pdo->prepare("SELECT * FROM queue WHERE user_id = ? AND status IN ('waiting','serving')");
$stmt->execute([$user_id]);
$existing = $stmt->fetch();

if ($existing) {
  echo json_encode(['success' => false, 'message' => 'Kamu sudah punya tiket aktif!']);
  exit;
}

// Ambil nomor terakhir
$stmt = $pdo->query("SELECT MAX(ticket_number) FROM queue");
$last = $stmt->fetchColumn();
$new_ticket = $last ? $last + 1 : 1;

// Simpan tiket baru
$stmt = $pdo->prepare("INSERT INTO queue (user_id, ticket_number) VALUES (?, ?)");
$stmt->execute([$user_id, $new_ticket]);

echo json_encode(['success' => true, 'ticket_number' => $new_ticket]);
?>
