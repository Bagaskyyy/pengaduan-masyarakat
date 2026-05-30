<?php
session_start();
include '../config/koneksi.php';
global $koneksi;

// 1. Proteksi Halaman: Wajib login sebagai admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. Cek apakah ID Petugas ada di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_petugas = mysqli_real_escape_string($koneksi, $_GET['id']);

    // 3. Eksekusi Query Hapus
    $query_hapus = mysqli_query($koneksi, "DELETE FROM petugas WHERE id_petugas = '$id_petugas'");

    if ($query_hapus) {
        echo "<script>
                alert('Data petugas lapangan berhasil dihapus!');
                window.location = 'user.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_escape_string($koneksi, mysqli_error($koneksi)) . "');
                window.location = 'user.php';
              </script>";
    }
} else {
    // Jika tidak ada ID di URL, kembalikan ke halaman user
    header("Location: user.php");
    exit;
}
?>