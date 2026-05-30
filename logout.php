<?php
session_start();

// Hapus semua variabel session
$_SESSION = [];

// Hancurkan session yang tersimpan di server
session_unset();
session_destroy();

// Redirect ke halaman index awal dengan alert sukses
echo "<script>
        alert('Anda telah berhasil keluar dari sistem.'); 
        window.location='index.php';
      </script>";
exit;
?>  