<?php
session_start();
include 'db.php';

if (!isset($_SESSION['verified']) || $_SESSION['verified'] !== true) {
    header("Location: request-reset.php");
    exit;
}

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($password !== $password_confirm) {
        $error = "Password dan konfirmasi password tidak sama.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];

        $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);
        if ($stmt->execute()) {
            session_unset();
            session_destroy();
            $success = true;
        } else {
            $error = "Gagal mengubah password. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ganti Password Baru</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: linear-gradient(90deg, #6e0b86 0%, #c215ee 80%);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background-color: #fff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      max-width: 400px;
      width: 100%;
      text-align: center;
      border: 2px solid #6e0b86;
    }
    h2 {
      margin-bottom: 1.5rem;
      color: #6e0b86;
    }
    input[type="password"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
    }
    .btn {
      width: 100%;
      padding: 0.75rem;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 0.5rem;
    }
    .btn-submit {
      background-color: #c215ee;
      color: #fff;
    }
    .btn-submit:hover {
      background-color: #6e0b86;
    }
    .btn-cancel {
      background-color: #dc3545;
      color: #fff;
    }
    .btn-cancel:hover {
      background-color: #c82333;
    }
    .error {
      color: red;
      margin-bottom: 1rem;
      font-size: 0.95rem;
    }
    .note {
      margin-top: 1rem;
      font-size: 0.9rem;
      color: #555;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>🔐 Ganti Password Baru</h2>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="post" action="">
      <input type="password" name="password" placeholder="Password baru" required autofocus>
      <input type="password" name="password_confirm" placeholder="Konfirmasi password" required>
      <button type="submit" class="btn btn-submit">Ganti Password</button>
    </form>
    <button class="btn btn-cancel" onclick="confirmCancel()">Batal</button>
    <p class="note">Pastikan password minimal 6 karakter dan cocok dengan konfirmasi.</p>
  </div>

  <script>
    function confirmCancel() {
      Swal.fire({
        title: 'Yakin ingin membatalkan?',
        text: "Perubahan password tidak akan disimpan.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, batalkan',
        cancelButtonText: 'Tidak'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = 'profil.php';
        }
      });
    }

    <?php if ($success): ?>
    Swal.fire({
      title: 'Berhasil!',
      text: 'Password berhasil diubah. Silakan login kembali.',
      icon: 'success',
      confirmButtonText: 'OK'
    }).then(() => {
      window.location.href = 'admin.php';
    });
    <?php endif; ?>
  </script>

</body>
</html>
