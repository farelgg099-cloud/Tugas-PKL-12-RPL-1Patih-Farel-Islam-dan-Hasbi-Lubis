<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Ambil antrean yang sedang dilayani
    $stmt = $pdo->query("SELECT ticket_number, name, served_at FROM queue WHERE status = 'serving' ORDER BY served_at ASC LIMIT 1");
    $serving = $stmt->fetch();

    // Hitung jumlah antrean yang menunggu
    $stmt = $pdo->query("SELECT COUNT(*) AS cnt FROM queue WHERE status = 'waiting'");
    $waiting_count = (int) $stmt->fetchColumn();

    // Ambil daftar antrean yang menunggu (maksimal 10)
    $stmt = $pdo->query("SELECT ticket_number, name, created_at FROM queue WHERE status = 'waiting' ORDER BY ticket_number ASC LIMIT 10");
    $waiting_list = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'serving' => $serving ?: null,
        'waiting_count' => $waiting_count,
        'waiting_list' => $waiting_list
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
