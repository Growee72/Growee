<?php
// db_connect.php

// Ganti sesuai konfigurasi XAMPP/server Anda
$host = 'localhost'; // Umumnya 'localhost' untuk XAMPP
$username = 'root'; // Umumnya 'root' untuk XAMPP
$password = ''; // Kosong jika di XAMPP (tanpa password)
$database = 'hopecafe_db'; // Nama database yang sudah Anda buat

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Memeriksa koneksi
if ($conn->connect_error) {
    // Berhenti dan tampilkan pesan error jika koneksi gagal
    die("Koneksi Database Gagal: " . $conn->connect_error);
}

// Opsional: Atur encoding
$conn->set_charset("utf8mb4");

// Catatan: Anda perlu memanggil file ini (include 'db_connect.php';) di file hopecafe.php
// sebelum Anda mulai menggunakan query SQL (misalnya: $conn->query("SELECT * FROM products")).
?>