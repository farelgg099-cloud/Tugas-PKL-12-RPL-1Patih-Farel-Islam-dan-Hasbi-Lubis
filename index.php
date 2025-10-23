<?php
session_start();

// Jika sudah login sebagai admin, langsung ke home.php
if (isset($_SESSION['role']) && $_SESSION['role'] == 1) {
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Landing Page - Sistem Berkas Kecamatan Mauk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
    background: linear-gradient(90deg, #6e0b86 0%, #c215ee 100%);
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
    }
    .hero {
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
      url('kec.jpeg') center/cover;
      color: white;
      text-align: center;
      padding: 120px 20px;
    }
    .btn-primary {
      background-color: #28a745;
      border: none;
    }
    .btn-primary:hover {
      background-color: #218838;
    }
    footer {
      background: linear-gradient(90deg, #6e0b86 0%, #c215ee 100%);
      padding: 15px;
      text-align: center;
      margin-top: 50px;
    }
    .fitur {
      color: white;
      background: linear-gradient(90deg, #6e0b86 0%, #c215ee 100%);
    }
.fitur-card {
  transition: all 0.3s ease;
  cursor: pointer;
}
.fitur-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  background-color: #f8f9fa;
}
.galeri-img {
  width: 100%;
  height: 250px;       /* Atur tinggi gambar sesuai kebutuhan */
  object-fit: cover;   /* Potong gambar agar proporsional */
  border-radius: 8px;  /* Opsional: sudut melengkung */
}

  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Kecamatan Mauk</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="#home" class="nav-link">Beranda</a></li>
        <li class="nav-item"><a href="#fitur" class="nav-link">Fitur</a></li>
        <li class="nav-item"><a href="#galeri" class="nav-link">Galeri</a></li>
      </ul>
    </div>
  </div>
</nav>

<section id="home" class="hero">
  <div class="container">
    <h1 class="fw-bold">Selamat Datang di Web Kecamatan Mauk</h1>
    <p class="lead mt-3">Kelola dan pantau proses pembuatan berkas dengan mudah.</p>
  </div>
</section>

<section id="fitur" class="py-5 text-center">
  <div class="container">
    <h2 class="fw-bold mb-4">Fitur Utama</h2>
    <div class="row g-4">

      <div class="col-md-6">
        <a href="home.php" class="text-decoration-none">
          <div class="card border-0 shadow-sm h-100 fitur-card">
            <div class="card-body">
              <h5 class="card-title">📄 Pencarian data proses</h5>
              <p class="card-text">Tambahkan, ubah, dan pantau status berkas secara real-time.</p>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6">
        <a href="antre.php" class="text-decoration-none">
          <div class="card border-0 shadow-sm h-100 fitur-card">
            <div class="card-body">
              <h5 class="card-title">📊 Antrean online</h5>
              <p class="card-text">Admin dapat melihat data harian dengan tampilan grafik interaktif.</p>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</section>

<section id="galeri" class="bg-light py-5 text-center">
  <div class="container">
    <h2 class="fw-bold mb-4">Galeri</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <img src="keca.jpeg" 
             class="img-fluid galeri-img" alt="">
      </div>
      <div class="col-md-4">
        <img src="pus.jpeg" 
             class="img-fluid galeri-img" alt="">
      </div>
      <div class="col-md-4">
        <img src="tugu.jpg" 
             class="img-fluid galeri-img" alt="">
      </div>
    </div>
  </div>
</section>


<footer>
  <p>© <?= date('Y') ?> Kecamatan Mauk. All rights reserved.</p>
</footer>

</body>
</html>
