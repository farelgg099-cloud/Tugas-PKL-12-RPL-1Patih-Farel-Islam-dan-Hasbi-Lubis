<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // sesuaikan path jika manual

session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

    // Cek email di database
    $stmt = $conn->prepare("SELECT username FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $code = random_int(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $code;
        $_SESSION['code_expiry'] = time() + 300;

        $mail = new PHPMailer(true);
        try {
            // Konfigurasi SMTP Gmail
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'farelgg099@gmail.com'; // Ganti dengan email Gmail Anda
            $mail->Password = 'kyda qdkr kdwc zjid'; // Ganti dengan App Password Gmail (lihat catatan)
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('farelgg099@gmail.com', 'Admin System');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Kode Verifikasi Ganti Password';
            $mail->Body = "Kode verifikasi Anda adalah: <b>$code</b><br>Kode ini berlaku selama 5 menit.";

            $mail->send();
            header("Location: verify-code.php");
            exit;
        } catch (Exception $e) {
            $error = "Gagal mengirim email. Error: " . $mail->ErrorInfo;
        }
    } else {
        $error = "Email tidak ditemukan.";
    }
}
?>
<?php
if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_code'])) {
    header("Location: request-reset.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_code = $_POST['code'] ?? '';
    if (time() > $_SESSION['code_expiry']) {
        $error = "Kode verifikasi sudah kadaluarsa. Silakan minta kode baru.";
        session_unset();
        session_destroy();
    } elseif ($input_code == $_SESSION['reset_code']) {
        $_SESSION['verified'] = true;
        header("Location: reset-password.php");
        exit;
    } else {
        $error = "Kode verifikasi salah.";
    }
}
?>
<!-- Form HTML sama seperti sebelumnya -->


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verifikasi Kode OTP</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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
    input[type="text"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      text-align: center;
    }
    button {
      width: 100%;
      padding: 0.75rem;
      background-color: #c215ee;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #6e0b86;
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
    <h2>🔐 Verifikasi Kode OTP</h2>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="post" action="">
      <input type="text" name="code" placeholder="Masukkan kode 6 digit" required pattern="\d{6}" maxlength="6">
      <button type="submit">Verifikasi</button>
    </form>
    <p class="note">Kode OTP berlaku selama 5 menit. Silakan cek email Anda.</p>
  </div>

</body>
</html>

