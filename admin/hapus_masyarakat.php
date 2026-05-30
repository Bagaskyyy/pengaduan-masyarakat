<?php
session_start();
include '../config/koneksi.php';
global $koneksi;

// 1. Proteksi Halaman: Wajib login sebagai admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. Cek apakah ID (NIK) Masyarakat ada di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $nik = mysqli_real_escape_string($koneksi, $_GET['id']);

    // 3. Eksekusi Query Hapus berdasarkan kolom 'nik'
    $query_hapus = mysqli_query($koneksi, "DELETE FROM masyarakat WHERE nik = '$nik'");

    if ($query_hapus) {
        echo "<script>
                alert('Data masyarakat berhasil dihapus dari sistem!');
                window.location = 'user.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_escape_string($koneksi, mysqli_error($koneksi)) . "');
                window.location = 'user.php';
              </script>";
    }
} else {
    // Jika diakses langsung tanpa membawa NIK di URL, kembalikan ke halaman user
    header("Location: user.php");
    exit;
}
?>