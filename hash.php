<?php
// Ganti 'password_baru_anda' dengan password yang ingin Anda gunakan
$password_plain = 'Patih099#';
// Membuat hash dari password
$hash = password_hash($password_plain, PASSWORD_DEFAULT);
// Tampilkan hasil hash
echo "Password asli: " . $password_plain . "<br>";
echo "Password hash: " . $hash;
?>