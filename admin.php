<?php
session_start();
include 'db.php';
$error = '';
$success = '';

// LOGIN LOGIC
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['role'] = $admin['role']; // role bisa berupa '1' atau '0'
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Admin - Sistem Berkas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="admin.css" />
</head>
<body>
  <div class="login-container" role="main">
    <div class="login-box" aria-labelledby="loginTitle" aria-describedby="loginDesc">
      <h2 id="loginTitle">🔐 Login Admin</h2>
      <p id="loginDesc" class="login-desc">Masukkan username dan password Anda untuk masuk.</p>
      <?php if ($error): ?>
          <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <form method="POST" action="admin.php" novalidate>
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" required autocomplete="username" aria-required="true" autofocus/>
          
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required autocomplete="current-password" aria-required="true" />
          
          <button type="submit" name="login" aria-label="Login sebagai admin">Login</button>
      </form>
    </div>
  </div>
</body>
</html>
