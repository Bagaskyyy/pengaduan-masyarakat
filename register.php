<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['register'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; 
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    $query_register = mysqli_query($koneksi, "INSERT INTO masyarakat (nik, nama, username, password, alamat, no_hp, email) VALUES ('$nik', '$nama', '$username', '$password', '$alamat', '$no_hp', '$email')");

    if ($query_register) {
        echo "<script>
                alert('Pendaftaran Berhasil! Silakan Masuk.');
                window.location='login.php';
              </script>";
    } else {
        $error_register = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Si Pesat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-light: #0f766e;
            --neutral-bg: #eef2f3;
            --text-main: #1f2937;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #eef2f3 0%, #d5e3e6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .auth-container {
            max-width: 1000px;
            width: 100%;
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(6, 78, 59, 0.1);
            overflow: hidden;
        }
        @media (min-width: 768px) {
            .auth-container {
                height: 500px;
            }
            .auth-container .side-panel {
                height: 100%;
            }
        }
        /* Side Panel Lengkung Kanan */
        .side-panel {
            background: var(--emerald-dark);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
            border-radius: 0 100px 100px 0;
        }
        
        /* Kustomisasi Floating Label */
        .form-floating > .form-control-custom {
            background-color: #f3f4f6;
            border: none;
            border-radius: 10px;
            padding-top: 1.625rem;
            padding-bottom: .625rem;
            height: calc(3.5rem + 2px);
            line-height: 1.25;
            font-size: 0.92rem;
        }
        .form-floating > .form-control-custom:focus {
            background-color: #f3f4f6;
            box-shadow: 0 0 0 2px var(--emerald-dark);
        }
        .form-floating > label {
            padding: 1rem 0.95rem;
            color: #6b7280;
            font-size: 0.88rem;
        }
        .form-floating > .form-control-custom:focus ~ label,
        .form-floating > .form-control-custom:not(:placeholder-shown) ~ label {
            color: var(--emerald-dark);
            transform: scale(.85) translateY(-0.5rem) translateX(.15rem);
        }

        /* Style Khusus untuk Posisi Icon Mata di Form Registrasi */
        .password-wrapper {
            position: relative;
        }
        .password-wrapper .form-control-custom {
            padding-right: 45px;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            z-index: 10;
            font-size: 1.1rem;
            transition: color 0.2s;
        }
        .toggle-password:hover {
            color: var(--emerald-dark);
        }

        .btn-emerald {
            background-color: var(--emerald-dark);
            color: white;
            font-weight: 600;
            padding: 12px 36px;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .btn-emerald:hover {
            background-color: #043629;
            color: white;
        }
        .btn-outline-white {
            border: 2px solid #ffffff;
            color: #ffffff;
            font-weight: 600;
            padding: 10px 36px;
            border-radius: 10px;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-outline-white:hover {
            background-color: #ffffff;
            color: var(--emerald-dark);
        }
        .mobile-switch-link {
            color: var(--emerald-dark);
            font-weight: 600;
            text-decoration: none;
        }
        .mobile-switch-link:hover {
            color: var(--emerald-light);
            text-decoration: underline;
        }
        .btn-back-home {
            color: #6b7280;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }
        .btn-back-home:hover {
            color: var(--emerald-dark);
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center px-3 px-md-0">
    <div class="auth-container row m-0">
        
        <div class="col-12 col-md-4 side-panel d-none d-md-flex order-last order-md-first">
            <h2 class="fw-bold mb-3">Sudah Terdaftar?</h2>
            <p class="mb-4 opacity-75 px-3 small">Jika Anda sudah memiliki akun, silakan masuk kembali untuk melanjutkan laporan / memantau status pengaduan Anda.</p>
            <a href="login.php" class="btn btn-outline-white">MASUK AKUN</a>
        </div>

        <div class="col-12 col-md-8 d-flex flex-column justify-content-center p-4 p-lg-5">
            <div class="text-center text-md-start ps-md-3">
                <h2 class="fw-bold text-main mb-1" style="font-size: 1.6rem;">Buat Akun Baru</h2>
                <p class="text-muted small mb-3">Lengkapi data diri Anda untuk memulai pengaduan.</p>
            </div>
            
            <?php if (isset($error_register)) : ?>
                <div class="alert alert-danger py-1 px-3 rounded-3 text-center small mb-2 border-0 mx-md-3" style="background-color: #fef2f2; color: #991b1b; font-size: 0.85rem;">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> Gagal mendaftar, periksa kembali data Anda!
                </div>
            <?php endif; ?>
            
            <form action="" method="POST" class="w-100 px-md-3">
                <div class="row g-2 mb-2">
                    <div class="col-12 col-md-6">
                        <div class="form-floating">
                            <input type="text" name="nik" class="form-control form-control-custom" id="floatingNik" placeholder="NIK Sesuai KTP" required autocomplete="off">
                            <label for="floatingNik">NIK Sesuai KTP</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-floating">
                            <input type="text" name="nama" class="form-control form-control-custom" id="floatingNama" placeholder="Nama Lengkap" required autocomplete="off">
                            <label for="floatingNama">Nama Lengkap</label>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-12 col-md-6">
                        <div class="form-floating">
                            <input type="text" name="username" class="form-control form-control-custom" id="floatingRegUser" placeholder="Username" required autocomplete="off">
                            <label for="floatingRegUser">Username Baru</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-floating password-wrapper">
                            <input type="password" name="password" class="form-control form-control-custom" id="floatingRegPass" placeholder="Password" required>
                            <label for="floatingRegPass">Password</label>
                            <i class="fa-solid fa-eye-slash toggle-password" id="btnToggleRegPassword"></i>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-12 col-md-6">
                        <div class="form-floating">
                            <input type="text" name="no_hp" class="form-control form-control-custom" id="floatingHp" placeholder="No. HP Aktif" maxlength="15" autocomplete="off">
                            <label for="floatingHp">No. HP Aktif</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-floating">
                            <input type="email" name="email" class="form-control form-control-custom" id="floatingEmail" placeholder="Alamat Email" autocomplete="off">
                            <label for="floatingEmail">Alamat Email</label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-2">
                    <input type="text" name="alamat" class="form-control form-control-custom" id="floatingAlamat" placeholder="Alamat Tinggal" required autocomplete="off">
                    <label for="floatingAlamat">Alamat Tinggal Lengkap</label>
                </div>

                <div class="text-md-end text-center mt-3">
                    <button type="submit" name="register" class="btn btn-emerald px-5 w-100 w-md-auto mb-2">KIRIM & DAFTAR</button>
                    <div class="text-center d-block d-md-none mb-3 small">
                        <span class="text-muted">Sudah memiliki akun?</span> 
                        <a href="login.php" class="mobile-switch-link">Masuk di sini</a>
                    </div>
                    <div class="text-center">
                        <a href="index.php" class="btn-back-home small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    const btnToggleRegPassword = document.getElementById('btnToggleRegPassword');
    const inputRegPassword = document.getElementById('floatingRegPass');

    btnToggleRegPassword.addEventListener('click', function () {
        // Cek dan ubah tipe input
        const type = inputRegPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        inputRegPassword.setAttribute('type', type);
        
        // Toggle ikon mata Font Awesome
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>