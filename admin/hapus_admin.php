<?php
session_start();
include '../config/koneksi.php';
global $koneksi;

// 1. Proteksi Halaman: Wajib login sebagai admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. Cek apakah ID Admin ada di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_admin = mysqli_real_escape_string($koneksi, $_GET['id']);

    // KEAMANAN KRITIS: Cegah admin menghapus dirinya sendiri yang sedang login
    if ($id_admin == $_SESSION['id_admin']) {
        echo "<script>
                alert('Gagal! Anda tidak dapat menghapus akun administrator yang sedang Anda gunakan saat ini.');
                window.location = 'user.php';
              </script>";
        exit;
    }

    // 3. Eksekusi Query Hapus
    $query_hapus = mysqli_query($koneksi, "DELETE FROM admin WHERE id_admin = '$id_admin'");

    if ($query_hapus) {
        echo "<script>
                alert('Data administrator berhasil dihapus!');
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