 <?php
session_start();
include 'db.php';



// Jika belum login, anggap sebagai pengguna publik
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 0; // Role 0 = publik
}

// Jika role admin tapi belum login, redirect ke admin.php
if ($_SESSION['role'] == 1 && (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true)) {
    header("Location: admin.php");
    exit;
}

// Proses tambah data (hanya admin)
if (isset($_POST['tambah']) && $_SESSION['role'] == 1) {
    $stmt = $conn->prepare("INSERT INTO berkas 
        (nama_pembuat, nik, tgl_lahir, alamat, dokumen, status_persyaratan, status_proses, no_wa, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssssss", $_POST['nama_pembuat'], $_POST['nik'], $_POST['tgl_lahir'], $_POST['alamat'], 
                      $_POST['dokumen'], $_POST['status_persyaratan'], $_POST['status_proses'], $_POST['no_wa']);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

// Proses hapus data (hanya admin)
if (isset($_POST['hapus']) && $_SESSION['role'] == 1) {
    $stmt = $conn->prepare("DELETE FROM berkas WHERE id = ?");
    $stmt->bind_param("i", $_POST['hapus_id']);
    $stmt->execute();
    header("Location: index.php?status=deleted");
    exit;
}

// Ambil filter status proses jika ada
$status_proses_filter = isset($_GET['status_proses']) ? trim($_GET['status_proses']) : '';
$nik = isset($_GET['nik']) ? trim($_GET['nik']) : ''; // tambahkan ini
// Ambil data untuk tabel berdasarkan role dan filter NIK dan status proses
if ($_SESSION['role'] == 1) {
    if (!empty($status_proses_filter) && isset($nik) && !empty($nik)) {
        // Filter berdasarkan NIK dan status proses
        $stmt = $conn->prepare("SELECT * FROM berkas WHERE nik = ? AND status_proses = ? ORDER BY id DESC");
        $stmt->bind_param("ss", $nik, $status_proses_filter);
        $stmt->execute();
        $result = $stmt->get_result();
    } elseif (!empty($status_proses_filter)) {
        // Filter hanya berdasarkan status proses
        $stmt = $conn->prepare("SELECT * FROM berkas WHERE status_proses = ? ORDER BY id DESC");
        $stmt->bind_param("s", $status_proses_filter);
        $stmt->execute();
        $result = $stmt->get_result();
    } elseif (isset($nik) && !empty($nik)) {
        // Filter hanya berdasarkan NIK
        $stmt = $conn->prepare("SELECT * FROM berkas WHERE nik = ? ORDER BY id DESC");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        // Tanpa filter
        $result = $conn->query("SELECT * FROM berkas ORDER BY id DESC");
    }
} else {
    // Untuk publik
    if (!empty($status_proses_filter) && isset($nik) && !empty($nik)) {
        $stmt = $conn->prepare("SELECT * FROM berkas WHERE nik = ? AND status_proses = ? ORDER BY id DESC");
        $stmt->bind_param("ss", $nik, $status_proses_filter);
        $stmt->execute();
        $result = $stmt->get_result();
    } elseif (!empty($status_proses_filter)) {
        $stmt = $conn->prepare("SELECT * FROM berkas WHERE status_proses = ? ORDER BY id DESC");
        $stmt->bind_param("s", $status_proses_filter);
        $stmt->execute();
        $result = $stmt->get_result();
    } elseif (isset($nik) && !empty($nik)) {
        $stmt = $conn->prepare("SELECT * FROM berkas WHERE nik = ? ORDER BY id DESC");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = null; // Publik tanpa filter NIK tidak dapat lihat data
    }
}


// --- Data Harian untuk Chart ---
$chartDaily = ["labels" => [], "data" => []];
$tempLabels = [];
$tempData = [];
if ($_SESSION['role'] == 1) {
    $dailyQuery = $conn->query("SELECT DATE(created_at) as tanggal, COUNT(*) as jumlah  
                                FROM berkas  
                                GROUP BY DATE(created_at)  
                                ORDER BY tanggal ASC");
    while ($row = $dailyQuery->fetch_assoc()) {
        $tempLabels[] = $row['tanggal'];
        $tempData[] = $row['jumlah'];
    }
    // Ambil 7 hari terakhir
    $last7Labels = array_slice($tempLabels, -7);
    $last7Data = array_slice($tempData, -7);
    $chartDaily['labels'] = $last7Labels;
    $chartDaily['data'] = $last7Data;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beranda - Sistem Berkas</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styleawal.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<nav>
  <div class="nav-left">
    <div class="logo"></div>
    <div class="site-title">Kecamatan Mauk</div>
  </div>
  <div class="nav-right">
    <a href="index.php" class="nav-link">Beranda</a>
    <?php if ($_SESSION['role'] == 1): ?>
<div class="nav-dropdown">
  <button class="hamburger-toggle" aria-label="Menu">&#9776;</button>
  <div class="dropdown-content">
    <a href="tambah.php">➕ Tambah Data Baru</a>
    <a href="logout.php">🚪 Logout</a>
    <a href="profil.php">👤 Profil</a>
  </div>
</div>
<div class="dropdown-overlay"></div> <!-- overlay di luar nav-dropdown -->
    <?php endif; ?>
  </div>
</nav>

<main>
   <div class="top-section">
    <?php if ($_SESSION['role'] == 1): ?>
    <div class="chart-container">
    <div class="chart-card">
    	<h2>📊 Chart Harian</h2>
      <canvas id="chartHarian" width="400" height="200"></canvas> <!-- height dikurangi untuk lebih kecil -->
      </div>
    </div>
    <?php endif; ?>
    <div class="search-container">
<form method="GET" class="search-box">
  <h2>🔍 Cari Berdasarkan NIK</h2>
  <input type="text" name="nik" placeholder="Masukkan NIK..." required value="<?= isset($nik) ? htmlspecialchars($nik) : '' ?>" />
  <?php if (!empty($status_proses_filter)): ?>
    <input type="hidden" name="status_proses" value="<?= htmlspecialchars($status_proses_filter) ?>" />
  <?php endif; ?>
  <button type="submit">Cari</button>
</form>
    </div>
  </div>
<?php if ($_SESSION['role'] == 1): ?>
<form method="GET" class="filter-box">
  <label for="status_proses_filter">Filter Status Proses:</label>
  <select name="status_proses" id="status_proses_filter">
    <option value="">-- Semua Status --</option>
    <option value="Sedang Diproses" <?= (isset($_GET['status_proses']) && $_GET['status_proses'] === 'Sedang Diproses') ? 'selected' : '' ?>>Sedang Diproses</option>
    <option value="Sudah Diproses" <?= (isset($_GET['status_proses']) && $_GET['status_proses'] === 'Sudah Diproses') ? 'selected' : '' ?>>Sudah Diproses</option>
  </select>
  <?php if (isset($nik) && !empty($nik)): ?>
    <input type="hidden" name="nik" value="<?= htmlspecialchars($nik) ?>" />
  <?php endif; ?>
  <a href="export-excel.php?status_proses=<?= urlencode($_GET['status_proses'] ?? '') ?>&nik=<?= urlencode($_GET['nik'] ?? '') ?>" 
     class="btn-export">
     📥 Export
  </a>
</form>
<?php endif; ?>
<div class="table-container">
  <div class="table-wrapper">
    <?php if ($result && $result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIK</th>
            <th>Tgl Lahir</th>
            <th>Alamat</th>
            <th>Dokumen</th>
            <th>Status Persyaratan</th>
            <th>Status Proses</th>
            <th>No WA</th>
            <?php if ($_SESSION['role'] == 1): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
<?php
$no = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    // Kolom No
    echo "<td data-label='No'>{$no}</td>";

    // Kolom Nama
    echo "<td data-label='Nama'>";
    if ($_SESSION['role'] == 1) {
        echo "<input type='text' class='editable' data-id='{$row['id']}' data-field='nama_pembuat' value='".htmlspecialchars($row['nama_pembuat'])."'>";
    } else {
        echo htmlspecialchars($row['nama_pembuat']);
    }
    echo "</td>";

    // Kolom NIK
    echo "<td data-label='NIK'>";
    if ($_SESSION['role'] == 1) {
        echo "<input type='text' class='editable' data-id='{$row['id']}' data-field='nik' value='".htmlspecialchars($row['nik'])."'>";
    } else {
        echo htmlspecialchars($row['nik']);
    }
    echo "</td>";

    // Kolom Tgl Lahir
    echo "<td data-label='Tgl Lahir'>";
    if ($_SESSION['role'] == 1) {
        echo "<input type='date' class='editable' data-id='{$row['id']}' data-field='tgl_lahir' value='{$row['tgl_lahir']}'>";
    } else {
        echo htmlspecialchars($row['tgl_lahir']);
    }
    echo "</td>";

    // Kolom Alamat
    echo "<td data-label='Alamat'>";
    if ($_SESSION['role'] == 1) {
        echo "<input type='text' class='editable' data-id='{$row['id']}' data-field='alamat' value='".htmlspecialchars($row['alamat'])."'>";
    } else {
        echo htmlspecialchars($row['alamat']);
    }
    echo "</td>";

    // Kolom Dokumen
    echo "<td data-label='Dokumen'>";
    if ($_SESSION['role'] == 1) {
        echo "<select class='editable' data-id='{$row['id']}' data-field='dokumen'>";
        $dokumenOptions = ['KTP', 'E-KTP', 'KK', 'KIA', 'Akta kelahiran', 'Akta kematian', 'Surat pindah datang', 'Surat pindah keluar'];
        foreach ($dokumenOptions as $opt) {
            $selected = ($row['dokumen'] == $opt) ? 'selected' : '';
            echo "<option value='$opt' $selected>$opt</option>";
        }
        echo "</select>";
    } else {
        echo htmlspecialchars($row['dokumen']);
    }
    echo "</td>";

    // Kolom Status Persyaratan
    echo "<td data-label='Status Persyaratan'>";
    if ($_SESSION['role'] == 1) {
        echo "<select class='editable' data-id='{$row['id']}' data-field='status_persyaratan'>";
        $statusOptions = ['Sudah Lengkap', 'Belum Lengkap'];
        foreach ($statusOptions as $opt) {
            $selected = ($row['status_persyaratan'] == $opt) ? 'selected' : '';
            echo "<option value='$opt' $selected>$opt</option>";
        }
        echo "</select>";
    } else {
        echo htmlspecialchars($row['status_persyaratan']);
    }
    echo "</td>";

    // Kolom Status Proses
    echo "<td data-label='Status Proses'>";
    if ($_SESSION['role'] == 1) {
        echo "<select class='editable' data-id='{$row['id']}' data-field='status_proses'>";
        $prosesOptions = ['Sedang Diproses', 'Sudah Diproses'];
        foreach ($prosesOptions as $opt) {
            $selected = ($row['status_proses'] == $opt) ? 'selected' : '';
            echo "<option value='$opt' $selected>$opt</option>";
        }
        echo "</select>";
    } else {
        echo htmlspecialchars($row['status_proses']);
    }
    echo "</td>";

    // Kolom No WA
    echo "<td data-label='No WA'>";
    if ($_SESSION['role'] == 1) {
        echo "<input type='text' class='editable' data-id='{$row['id']}' data-field='no_wa' value='".htmlspecialchars($row['no_wa'])."'>";
    } else {
        echo htmlspecialchars($row['no_wa']);
    }
    echo "</td>";

    // Kolom Aksi (hanya admin)
    if ($_SESSION['role'] == 1) {
        echo "<td data-label='Aksi'>
            <form method='POST' onsubmit=\"return confirm('Yakin ingin menghapus?');\">
              <input type='hidden' name='hapus_id' value='{$row['id']}'>
              <button type='submit' name='hapus'>Hapus</button>
              <button type='button' class='chat-wa-btn' title='Chat WhatsApp' 
                data-nama='".htmlspecialchars($row['nama_pembuat'], ENT_QUOTES)."' 
                data-nik='".htmlspecialchars($row['nik'], ENT_QUOTES)."' 
                data-tgl='".htmlspecialchars($row['tgl_lahir'], ENT_QUOTES)."' 
                data-alamat='".htmlspecialchars($row['alamat'], ENT_QUOTES)."' 
                data-dokumen='".htmlspecialchars($row['dokumen'], ENT_QUOTES)."' 
                data-status='".htmlspecialchars($row['status_persyaratan'], ENT_QUOTES)."' 
                data-proses='".htmlspecialchars($row['status_proses'], ENT_QUOTES)."' 
                data-wa='".htmlspecialchars($row['no_wa'], ENT_QUOTES)."'>
                💬 WA
              </button>
            </form>
        </td>";
    }

    echo "</tr>";
    $no++;
}
?>
</tbody>

      </table>
    <?php else: ?>
      <div class="typing-wrapper">
<h2 class="typing">CARI DATA PROSES PEMBUATAN BERKAS?</h2>
</div>
      <p>Masukkan NIK yang valid untuk mencari data proses pembuatan berkas.</p>
    <?php endif; ?>
  </div>
  </div>
</main>

<footer>
  &copy; <?= date('Y') ?> Sistem Berkas. All rights reserved.
</footer>

<?php if ($_SESSION['role'] == 1): ?>
<script>
const chartDaily = <?= json_encode($chartDaily); ?>;
new Chart(document.getElementById('chartHarian'), {
  type: 'line',
  data: {
    labels: chartDaily.labels,
    datasets: [{
      label: 'Jumlah Data Masuk',
      data: chartDaily.data,
      borderColor: '#27ae60',
      backgroundColor: 'rgba(39,174,96,0.2)',
      tension: 0.3,
      fill: true,
      pointRadius: 5
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: true }},
    scales: { 
      y: { beginAtZero: true },
      x: { ticks: { display: false } } // Sembunyikan label tanggal/tahun di sumbu x
    }
  }
});
</script>
<?php endif; ?>
<?php
if (isset($_GET['nik']) && !empty(trim($_GET['nik'])) && $result && $result->num_rows === 0) {
    echo "<script>
        Swal.fire({
            icon: 'info',
            title: 'NIK Tidak Terdaftar',
            text: 'Data dengan NIK tersebut tidak ditemukan',
            confirmButtonText: 'OK'
        });
    </script>";
}
?>
<script>
const hamburger = document.querySelector('.hamburger-toggle');
const dropdown = document.querySelector('.nav-dropdown');
const overlay = document.querySelector('.dropdown-overlay');

if (hamburger && dropdown && overlay) {
  hamburger.addEventListener('click', () => {
    dropdown.classList.toggle('active');
    overlay.classList.toggle('active');
  });

  overlay.addEventListener('click', () => {
    dropdown.classList.remove('active');
    overlay.classList.remove('active');
  });
}
</script>
<?php if ($_SESSION['role'] == 1): ?>
<script>
  // Fungsi untuk update URL dengan parameter filter status_proses (khusus admin)
  function updateFilterParams() {
    const statusSelect = document.querySelector('select[name="status_proses"]');
    const params = new URLSearchParams(window.location.search);

    // Update atau hapus param status_proses
    if (statusSelect && statusSelect.value !== '') {
      params.set('status_proses', statusSelect.value);
    } else {
      params.delete('status_proses');
    }

    // Biarkan NIK tetap sesuai input form (tidak diubah otomatis)
    const nikField = document.querySelector('input[name="nik"]');
    if (nikField && nikField.value.trim() !== '') {
      params.set('nik', nikField.value.trim());
    }

    // Build URL baru
    const newUrl = window.location.pathname + '?' + params.toString();
    window.history.replaceState(null, '', newUrl);
    window.location.reload();
  }

  // Jalankan update hanya saat admin ganti filter status_proses
  document.addEventListener('DOMContentLoaded', () => {
    const statusSelect = document.querySelector('select[name="status_proses"]');
    if (statusSelect) {
      statusSelect.addEventListener('change', updateFilterParams);
    }
  });
</script>
<?php endif; ?>
<script src="autosave.js"></script>
<script src="wa.js"></script>
</body>
</html>
