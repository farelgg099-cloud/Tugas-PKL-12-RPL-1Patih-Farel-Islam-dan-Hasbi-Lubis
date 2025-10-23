<?php
session_start();
require 'dbpdo.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil info user
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Cek apakah user sudah punya tiket antrean
$stmt = $pdo->prepare("SELECT ticket_number, status FROM queue WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$user_id]);
$userTicket = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sistem Antrean Online</title>
<link rel="stylesheet" href="antre.css">
<style>
body {
  background: #f8f9fa;
  font-family: Arial, sans-serif;
}
.card {
  width: 400px;
  margin: 50px auto;
  background: white;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  padding: 20px;
}
h1, h2 {
  text-align: center;
}
.big {
  font-size: 3em;
  text-align: center;
  margin: 10px 0;
}
button {
  width: 100%;
  padding: 10px;
  border: none;
  background: #007bff;
  color: white;
  border-radius: 6px;
  cursor: pointer;
}
button:hover {
  background: #0056b3;
}
.status-row {
  display: flex;
  justify-content: space-between;
  margin: 10px 0;
}
.list ol {
  padding-left: 20px;
}
footer {
  text-align: center;
  margin-top: 20px;
}
.logout {
  text-align: right;
  margin-bottom: 10px;
}
.logout a {
  color: #dc3545;
  text-decoration: none;
}
.logout a:hover {
  text-decoration: underline;
}
</style>
</head>
<body>
<main class="card">
<div class="logout">
  Halo, <strong><?= htmlspecialchars($username) ?></strong> |
  <a href="logout.php">Logout</a>
</div>

<h1>Antrean Online</h1>

<section class="ticket-card">
<h2>Ambil Nomor Antrean</h2>

<?php if ($userTicket): ?>
  <div class="result">
    <p>Nomor antrean Anda:</p>
    <div class="big"><?= htmlspecialchars($userTicket['ticket_number']) ?></div>
    <p>Status: <strong><?= htmlspecialchars($userTicket['status']) ?></strong></p>
  </div>
<?php else: ?>
  <form id="ambilForm">
    <button type="submit" id="takeBtn">Ambil Nomor</button>
  </form>
  <div id="ticketResult" class="result" hidden>
    <p>Nomor antrean Anda:</p>
    <div id="ticketNumber" class="big"></div>
    <p id="ticketInfo"></p>
  </div>
<?php endif; ?>
</section>

<section>
<h2>Status Antrean</h2>
<div class="status-row">
  <div>Jumlah menunggu: <span id="countWaiting">-</span></div>
  <div>Sedang dilayani: <span id="currentServing">-</span></div>
</div>

<div class="list">
  <h3>Daftar Menunggu (10 terbaru)</h3>
  <ol id="waitingList"></ol>
</div>
</section>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const takeBtn = document.getElementById("takeBtn");
  const ticketResult = document.getElementById("ticketResult");
  const ticketNumber = document.getElementById("ticketNumber");
  const ticketInfo = document.getElementById("ticketInfo");
  const countWaiting = document.getElementById("countWaiting");
  const currentServing = document.getElementById("currentServing");
  const waitingList = document.getElementById("waitingList");

  // Ambil status antrean
  async function fetchStatus() {
    try {
      const res = await fetch("get_status.php");
      const data = await res.json();
      if (!data.success) return;
      countWaiting.textContent = data.waiting_count;
      currentServing.textContent = data.serving
        ? data.serving.ticket_number + (data.serving.name ? " — " + data.serving.name : "")
        : "-";

      waitingList.innerHTML = "";
      data.waiting_list.forEach((w) => {
        const li = document.createElement("li");
        li.textContent = w.ticket_number + (w.name ? " — " + w.name : "");
        waitingList.appendChild(li);
      });
    } catch (e) {
      console.error("Gagal mengambil status:", e);
    }
  }

  // Ambil nomor baru
  if (takeBtn) {
    takeBtn.addEventListener("click", async (e) => {
      e.preventDefault();
      takeBtn.disabled = true;

      try {
        const res = await fetch("take_ticket.php", { method: "POST" });
        const data = await res.json();

        if (data.success) {
          ticketResult.hidden = false;
          ticketNumber.textContent = data.ticket_number;
          ticketInfo.textContent = "Harap tunggu nomor Anda dipanggil.";
          takeBtn.style.display = "none";
        } else {
          alert(data.message || "Kamu sudah punya nomor antrean!");
        }
      } catch (err) {
        alert("Terjadi error saat ambil nomor.");
        console.error(err);
      }
    });
  }

  fetchStatus();
  setInterval(fetchStatus, 5000);
});
</script>
</body>
</html>
