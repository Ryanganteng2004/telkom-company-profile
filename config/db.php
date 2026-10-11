<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default password Laragon kosong
$db   = 'telkom_profile';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Set character set ke utf8mb4
$conn->set_charset("utf8mb4");