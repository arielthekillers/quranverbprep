<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db   = getenv('DB_NAME') ?: 'quranverbprep';
$port = (int)(getenv('DB_PORT') ?: 3306);

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db, $port);

// Cek koneksi
if ($conn->connect_error) {
    error_log("Koneksi database gagal: " . $conn->connect_error);
    http_response_code(500);
    die("Terjadi gangguan koneksi ke database.");
}

// Set charset ke UTF-8 agar mendukung bahasa Arab
$conn->set_charset("utf8mb4");
