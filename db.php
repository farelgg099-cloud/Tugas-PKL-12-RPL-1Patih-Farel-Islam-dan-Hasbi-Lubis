<?php
$host = 'localhost';
$user = 'root';
$pass = 'javed200865';
$db   = 'db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
