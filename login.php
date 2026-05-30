<?php

session_start();
include 'config/koneksi.php';

// Jika sudah login, langsung dipindahkan ke dashboard masing-masing sesuai role-nya
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'masyarakat') {
        header("Location: masyarakat/dashboard.php");
    } elseif ($_SESSION['role'] == 'petugas') {
        header("Location: petugas/dashboard.php");
    } elseif ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    }
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // 1. Cek Login di Tabel Masyarakat
    $cek_masyarakat = mysqli_query($koneksi, "SELECT * FROM masyarakat WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($cek_masyarakat) > 0) {
        $data = mysqli_fetch_assoc($cek_masyarakat);
        $_SESSION['login'] = true;
        $_SESSION['role'] = 'masyarakat';
        $_SESSION['id_user'] = $data['id_masyarakat'];
        $_SESSION['nama'] = $data['nama'];

        header("Location: masyarakat/dashboard.php");
        exit;
    }

    // 2. Cek Login di Tabel Petugas
    $cek_petugas = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($cek_petugas) > 0) {
        $data = mysqli_fetch_assoc($cek_petugas);
        $_SESSION['login'] = true;
        $_SESSION['role'] = 'petugas';
        $_SESSION['id_user'] = $data['id_petugas'];
        $_SESSION['nama'] = $data['nama_petugas'];

        header("Location: petugas/dashboard.php");
        exit;
    }

    // 3. Cek Login di Tabel Admin
    $cek_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($cek_admin) > 0) {
        $data = mysqli_fetch_assoc($cek_admin);
        $_SESSION['login'] = true;
        $_SESSION['role'] = 'admin';
        $_SESSION['id_admin'] = $data['id_admin'];
        $_SESSION['nama_admin'] = $data['nama_admin'];

        header("Location: admin/dashboard.php");
        exit;
    }

    // Jika tidak ada yang cocok di ketiga tabel
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Si Pesat</title>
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
        }

        .auth-container {
            max-width: 850px;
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

        /* Side Panel Lengkung Kiri */
        .side-panel {
            background: var(--emerald-dark);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
            border-radius: 100px 0 0 100px;
        }

        /* Kustomisasi Floating Label */
        .form-floating>.form-control-custom {
            background-color: #f3f4f6;
            border: none;
            border-radius: 10px;
            padding-top: 1.625rem;
            padding-bottom: .625rem;
            height: calc(3.5rem + 2px);
            line-height: 1.25;
            font-size: 0.95rem;
        }

        .form-floating>.form-control-custom:focus {
            background-color: #f3f4f6;
            box-shadow: 0 0 0 2px var(--emerald-dark);
        }

        .form-floating>label {
            padding: 1rem 0.95rem;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .form-floating>.form-control-custom:focus~label,
        .form-floating>.form-control-custom:not(:placeholder-shown)~label {
            color: var(--emerald-dark);
            transform: scale(.85) translateY(-0.5rem) translateX(.15rem);
        }

        /* Penyesuaian khusus untuk kolom password dan icon mata */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control-custom {
            padding-right: 45px; /* Beri ruang agar teks password tidak tertimpa icon */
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

            <div class="col-12 col-md-6 d-flex flex-column justify-content-center p-4 p-lg-5">
                <div class="text-center text-md-start ps-md-4">
                    <h2 class="fw-bold text-main mb-1" style="font-size: 1.75rem;">Masuk Akun</h2>
                    <p class="text-muted small mb-4">Silakan masuk menggunakan akun terdaftar Anda.</p>
                </div>

                <?php if (isset($error)) : ?>
                    <div class="alert alert-danger py-2 px-3 rounded-3 text-center small mb-3 border-0 mx-md-4" style="background-color: #fef2f2; color: #991b1b;">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> Username/Password salah!
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="w-100 px-md-4">
                    <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control form-control-custom" id="floatingUser" placeholder="Username" required autocomplete="off">
                        <label for="floatingUser">Username</label>
                    </div>

                    <div class="form-floating mb-3 password-wrapper">
                        <input type="password" name="password" class="form-control form-control-custom" id="floatingPass" placeholder="Password" required>
                        <label for="floatingPass">Password</label>
                        <i class="fa-solid fa-eye-slash toggle-password" id="btnTogglePassword"></i>
                    </div>

                    <div class="text-center text-md-start mb-2">
                        <button type="submit" name="login" class="btn btn-emerald w-100 mb-3">MASUK SEKARANG</button>
                        <div class="text-center d-block d-md-none mb-3 small">
                            <span class="text-muted">Belum memiliki akun?</span>
                            <a href="register.php" class="mobile-switch-link">Daftar di sini</a>
                        </div>
                        <div class="text-center">
                            <a href="index.php" class="btn-back-home small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                        </div>
                    </div>

                </form>
            </div>

            <div class="col-12 col-md-6 side-panel d-none d-md-flex">
                <h2 class="fw-bold mb-3">Selamat Datang!</h2>
                <p class="mb-4 opacity-75 px-4 small">Silakan daftarkan akun Anda terlebih dahulu untuk dapat mengakses dan menggunakan seluruh fasilitas layanan pengaduan warga.</p>
                <a href="register.php" class="btn btn-outline-white">DAFTAR AKUN</a>
            </div>

        </div>
    </div>

    <script>
        const btnTogglePassword = document.getElementById('btnTogglePassword');
        const inputPassword = document.getElementById('floatingPass');

        btnTogglePassword.addEventListener('click', function () {
            // Cek tipe input saat ini
            const type = inputPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            inputPassword.setAttribute('type', type);
            
            // Ubah class icon mata (fa-eye <-> fa-eye-slash)
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>

</html> 