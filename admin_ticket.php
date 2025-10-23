<?php
session_start();
require 'dbpdo.php';

// --- PROTEKSI ADMIN ---
// (kamu bisa tambahkan login admin sebenarnya, sementara dilewati)
if (!isset($_SESSION['is_admin'])) {
    $_SESSION['is_admin'] = true; // sementara dianggap admin
}

// --- Hapus tiket ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM queue WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_ticket.php");
    exit;
}

// --- Panggil antrean berikutnya ---
if (isset($_GET['next'])) {
    // tandai antrean sedang dilayani
    $pdo->exec("UPDATE queue SET status = 'done' WHERE status = 'serving'");
    $stmt = $pdo->query("SELECT id FROM queue WHERE status = 'waiting' ORDER BY ticket_number ASC LIMIT 1");
    $next = $stmt->fetch();
    if ($next) {
        $stmt = $pdo->prepare("UPDATE queue SET status = 'serving', served_at = NOW() WHERE id = ?");
        $stmt->execute([$next['id']]);
    }
    header("Location: admin_ticket.php");
    exit;
}

// --- Ambil semua antrean ---
$stmt = $pdo->query("SELECT * FROM queue ORDER BY ticket_number ASC");
$tickets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel Admin Antrean</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: #f5f6fa;
}
.container {
  margin-top: 50px;
}
h1 {
  margin-bottom: 30px;
}
table td, table th {
  text-align: center;
}
</style>
</head>
<body>
<div class="container">
  <h1 class="text-center">Panel Admin Antrean</h1>
  <div class="text-center mb-3">
    <a href="?next=1" class="btn btn-success">Panggil Berikutnya</a>
    <a href="antre.php" class="btn btn-secondary">Ke Halaman Pengguna</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nomor</th>
        <th>Nama</th>
        <th>Status</th>
        <th>Waktu Dibuat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tickets as $t): ?>
        <tr>
          <td><?= htmlspecialchars($t['id']) ?></td>
          <td><?= htmlspecialchars($t['ticket_number']) ?></td>
          <td><?= htmlspecialchars($t['name']) ?></td>
          <td><?= htmlspecialchars($t['status']) ?></td>
          <td><?= htmlspecialchars($t['created_at']) ?></td>
          <td>
            <a href="?delete=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus tiket ini?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
