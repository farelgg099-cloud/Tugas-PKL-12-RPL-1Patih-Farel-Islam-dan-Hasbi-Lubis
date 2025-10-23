<?php
$_SESSION['role'] = 0;
session_start();
// Hapus session admin
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);
unset($_SESSION['role']);
// Jika ingin hapus semua session:
// session_destroy();
// Redirect ke index.php dengan parameter alert
header("Location: index.php?logout=success");
exit;
