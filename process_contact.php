<?php
// Hubungkan ke database
require 'config/db.php';

// Pastikan halaman ini diakses melalui pengiriman form method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Tangkap dan bersihkan data input dari pengguna
    $nama    = trim($_POST['nama'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subjek  = trim($_POST['subjek'] ?? '');
    $pesan   = trim($_POST['pesan'] ?? '');

    // 2. Validasi sederhana (jika kosong atau format email salah)
    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?status=error");
        exit;
    }

    // 3. Simpan data ke database menggunakan Prepared Statements (Aman dari SQL Injection)
    $stmt = $conn->prepare("INSERT INTO pesan (nama, email, subjek, pesan, tanggal_kirim) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssss", $nama, $email, $subjek, $pesan);

    if ($stmt->execute()) {
        $stmt->close();
        // Jika berhasil, kembalikan ke halaman kontak dengan status sukses
        header("Location: contact.php?status=sukses");
        exit;
    } else {
        $stmt->close();
        // Jika gagal query database, kembalikan dengan status error
        header("Location: contact.php?status=error");
        exit;
    }
} else {
    // Jika file diakses langsung tanpa lewat form POST, arahkan balik ke contact.php
    header("Location: contact.php");
    exit;
}