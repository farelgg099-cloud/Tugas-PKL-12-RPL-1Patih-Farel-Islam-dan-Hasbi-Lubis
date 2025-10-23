<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
  try {
    $stmt->execute([$username, $password]);
    header("Location: login.php");
    exit;
  } catch (PDOException $e) {
    $error = "Username sudah digunakan.";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Akun Antrean</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <form method="post" class="p-4 bg-white rounded shadow" style="width: 300px;">
    <h4 class="mb-3 text-center">Daftar Akun</h4>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
    <button class="btn btn-success w-100">Daftar</button>
    <p class="text-center mt-3"><a href="login.php">Sudah punya akun?</a></p>
  </form>
</body>
</html>
