<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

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
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'farelgg099@gmail.com'; // email Gmail Anda
            $mail->Password = 'kyda qdkr kdwc zjid'; // app password Gmail Anda
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('farelgg099@gmail.com', 'Admin System');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Kode Verifikasi Ganti Password';
            $mail->Body = "Kode verifikasi Anda adalah: <b>$code</b><br>Kode ini berlaku selama 5 menit.";

            $mail->send();
            header("Location: verify-otp.php");
            exit;
        } catch (Exception $e) {
            $error = "Gagal mengirim email. Error: " . $mail->ErrorInfo;
        }
    } else {
        $error = "Email tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password Admin</title>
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
      min-height: 100vh;
      margin: 0;
      padding: 1rem;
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
      font-size: 1.5rem;
    }
    input[type="email"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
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

    /* ========== RESPONSIVE ========== */
    @media (max-width: 600px) {
      .container {
        padding: 1.5rem;
      }
      h2 {
        font-size: 1.25rem;
      }
      input[type="email"],
      button {
        font-size: 0.95rem;
        padding: 0.65rem;
      }
      .note {
        font-size: 0.85rem;
      }
    }

    @media (max-width: 400px) {
      .container {
        padding: 1rem;
        border-radius: 8px;
      }
      h2 {
        font-size: 1.1rem;
      }
      input[type="email"],
      button {
        font-size: 0.9rem;
        padding: 0.6rem;
      }
      .note {
        font-size: 0.8rem;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>🔐 Reset Password Admin</h2>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="post" action="" onsubmit="disableButton()">
      <input type="email" name="email" placeholder="Masukkan email Anda" required>
      <button type="submit" id="submitBtn">Kirim Kode Verifikasi</button>
    </form>
    <p class="note">Kode verifikasi akan dikirim ke email Anda dan berlaku selama 5 menit.</p>
  </div>

  <script>
    function disableButton() {
      const btn = document.getElementById('submitBtn');
      btn.disabled = true;
      btn.innerText = 'Mengirim...';
    }
  </script>

</body>
</html>

