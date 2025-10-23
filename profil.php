 <?php
session_start();
include 'db.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin.php");
    exit;
}

$username = $_SESSION['admin_username'];

// Ambil data admin dari database
$stmt = $conn->prepare("SELECT username, email, password FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      background: #f9f9fb;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem;
    }

    /* ===== Profile Card ===== */
    .profile-card {
      background: #fff;
      border-radius: 16px;
      padding: 2rem;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
      text-align: center;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .profile-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
    }

    .profile-card h2 {
      font-size: 1.8rem;
      font-weight: 700;
      color: #6e0b86;
      margin-bottom: 1.5rem;
    }

    .profile-info {
      text-align: left;
    }

    .profile-info p {
      margin: 1rem 0;
      font-size: 1rem;
      color: #333;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .label {
      font-weight: 600;
      color: #6e0b86;
      min-width: 90px;
      display: inline-block;
    }

    .password-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 0.8rem 0;
    }

    /* ===== Button Style ===== */
    .btn-inline {
      padding: 0.5rem 1rem;
      background: linear-gradient(90deg, #ae3ec9, #c215ee);
      color: #fff;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-inline:hover {
      background: linear-gradient(90deg, #720026, #9c0cb9);
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(114, 0, 38, 0.3);
    }

    /* ===== NAVBAR (tidak diubah, hanya dirapikan spacing) ===== */
    nav {
      background: linear-gradient(90deg, #6e0b86 0%, #c215ee 100%);
      padding: 0.75rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: #fff;
      box-shadow: 0 2px 8px rgba(114, 0, 38, 0.3);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .nav-left {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-left: -13px;
    }

    .logo {
      background-image: url('logokab.png');
      width: 40px;
      height: 40px;
      background-size: cover;
      background-position: center;
      border-radius: 2%;
    }

    .site-title {
      font-size: 0.9rem;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-right: -20px;
    }

.nav-link, .nav-dropdown-btn {
  color: #fff;
  font-weight: 600;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  background: transparent;
  text-decoration: none;
  border: 2px solid transparent;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

    .nav-link:hover,
    .nav-dropdown-btn:hover {
      background-color: rgba(255, 255, 255, 0.15);
      border-color: #fff;
    }

    .nav-dropdown {
      position: relative;
    }

    .dropdown-content {
      position: fixed;
      top: 0;
      right: 0;
      height: 100vh;
      width: 260px;
      background: linear-gradient(180deg, #6e0b86 0%, #c215ee 100%);
      box-shadow: -4px 0 12px rgba(114, 0, 38, 0.7);
      border-radius: 8px 0 0 8px;
      padding: 2rem 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
      transform: translateX(100%);
      transition: transform 0.3s ease;
      z-index: 1500;
    }

    .nav-dropdown.active .dropdown-content {
      transform: translateX(0);
    }

    .dropdown-content a {
      color: #fff;
      font-weight: 600;
      font-size: 1.1rem;
      padding: 0.75rem 1rem;
      border-radius: 6px;
      border: 2px solid transparent;
      transition: background-color 0.3s ease, border-color 0.3s ease;
      text-decoration: none;
    }

    .dropdown-content a:hover {
      background-color: rgba(255, 255, 255, 0.25);
    }

    .hamburger-toggle {
      background: transparent;
      border: none;
      font-size: 1.8rem;
      color: #fff;
      cursor: pointer;
      padding: 0.25rem 0.5rem;
      transition: color 0.3s ease;
      position: relative;
      z-index: 1300;
    }

    .hamburger-toggle:hover {
      color: #f0c;
    }

    .dropdown-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(0, 0, 0, 0.3);
      z-index: 1050;
      display: none;
      pointer-events: none;
    }

    .dropdown-overlay.active {
      display: block;
      pointer-events: auto;
    }
@media (max-width: 768px) {

  .profile-card {
    padding: 1.5rem;
    max-width: 90%;
  }

  .profile-card h2 {
    font-size: 1.5rem;
  }

  .profile-info p {
    font-size: 0.95rem;
    flex-direction: column;
    align-items: flex-start;
  }

  .label {
    min-width: auto;
  }

  .password-row {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }

  .btn-inline {
    width: 100%;
    text-align: center;
  }
}

@media (max-width: 480px) {
	
  .dropdown-content a {
    font-size: 1rem;
    padding: 0.6rem 0.8rem;
  }

  .profile-card h2 {
    font-size: 1.3rem;
  }

  .profile-info p {
    font-size: 0.9rem;
  }

  .btn-inline {
    font-size: 0.85rem;
  }
    .nav-left .site-title {
    font-size: 0.65rem;
    gap: 0.5rem;
    flex-wrap: wrap;
    max-width: 100%;
  }

  .nav-link,
  .nav-dropdown-btn {
    font-size: 0.7rem;
    padding: 0.3rem 0.6rem;
  }

  .dropdown-content a {
    font-size: 0.8rem;
    padding: 0.5rem 0.7rem;
  }

  .logo {
    width: 28px;
    height: 28px;
    margin-left: 0;
  }
}

  </style>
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
      <div class="dropdown-overlay"></div>
      <?php endif; ?>
    </div>
  </nav>

  <main>
    <div class="profile-card">
      <h2>👤 Profil Admin</h2>
      <div class="profile-info">
        <p><span class="label">Username:</span> <?= htmlspecialchars($admin['username']); ?></p>
        <p><span class="label">Email:</span> <?= htmlspecialchars($admin['email']); ?></p>
        <div class="password-row">
          <p><span class="label">Password:</span> ********</p>
          <a href="request-reset.php" class="btn-inline">Ganti Password</a>
        </div>
      </div>
    </div>
  </main>

  <script>
    const hamburger = document.querySelector('.hamburger-toggle');
    const dropdown = document.querySelector('.nav-dropdown');
    const overlay = document.querySelector('.dropdown-overlay');

    hamburger.addEventListener('click', () => {
      dropdown.classList.toggle('active');
      overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', () => {
      dropdown.classList.remove('active');
      overlay.classList.remove('active');
    });
  </script>
</body>
</html>
