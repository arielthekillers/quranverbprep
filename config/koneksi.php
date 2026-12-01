<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "quranverbprep";

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset ke UTF-8 agar mendukung bahasa Arab
$conn->set_charset("utf8mb4");
