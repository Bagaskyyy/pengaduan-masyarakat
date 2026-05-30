<?php
session_start();
// Mundur 1 folder untuk mengambil file koneksi
include '../config/koneksi.php';
global $koneksi;

// Proteksi halaman: Pastikan hanya petugas atau admin yang bisa mengakses
if (!isset($_SESSION['login']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit;
}

// Pastikan ada parameter ID laporan yang dikirim lewat URL
if (isset($_GET['id'])) {
    $id_laporan = mysqli_real_escape_string($koneksi, $_GET['id']);

    // 1. KUNCI UTAMA: Hapus data di tabel anak (tanggapan) terlebih dahulu
    // Ini dilakukan agar tidak melanggar batasan Foreign Key di database
    $query_hapus_tanggapan = "DELETE FROM tanggapan WHERE id_laporan = '$id_laporan'";
    mysqli_query($koneksi, $query_hapus_tanggapan);

    // 2. Setelah tabel anak bersih, hapus data di tabel induk (laporan)
    $query_hapus_laporan = "DELETE FROM laporan WHERE id_laporan = '$id_laporan'";
    
    if (mysqli_query($koneksi, $query_hapus_laporan)) {
        // Jika berhasil, munculkan notifikasi dan lempar kembali ke halaman validasi
        echo "<script>
                alert('Sukses! Data laporan dan tanggapan terkait telah dihapus secara permanen dari sistem.');
                window.location='validasi.php';
              </script>";
    } else {
        // Jika gagal karena alasan lain, tampilkan pesan error detailnya
        echo "Gagal menghapus data laporan: " . mysqli_error($koneksi);
    }
} else {
    // Jika tidak ada ID di URL, kembalikan paksa ke halaman validasi
    header("Location: validasi.php");
    exit;
}
?>