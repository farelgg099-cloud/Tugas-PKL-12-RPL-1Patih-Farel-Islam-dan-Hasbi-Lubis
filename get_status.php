<?php
require 'dbpdo.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Ambil antrean yang sedang dilayani
    $stmt = $pdo->prepare("SELECT ticket_number, name FROM queue WHERE status = 'serving' ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    $serving = $stmt->fetch();

    // Hitung jumlah menunggu
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM queue WHERE status = 'waiting'");
    $stmt->execute();
    $waiting_count = (int)$stmt->fetchColumn();

    // Ambil daftar antrean menunggu (10 terbaru)
    $stmt = $pdo->prepare("SELECT ticket_number, name FROM queue WHERE status = 'waiting' ORDER BY ticket_number ASC LIMIT 10");
    $stmt->execute();
    $waiting_list = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'serving' => $serving ?: null,
        'waiting_count' => $waiting_count,
        'waiting_list' => $waiting_list
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
