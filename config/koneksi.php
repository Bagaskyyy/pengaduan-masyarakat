<?php
// Konfigurasi Database
$host     = "localhost";
$user     = "root";
$password = ""; // Kosongkan jika menggunakan bawaan XAMPP
$database = "pengaduan_masyarakat";

// Membuat koneksi menggunakan mysqli
$koneksi = mysqli_connect($host, $user, $password, $database, 3307);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>