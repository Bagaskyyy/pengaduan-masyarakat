<?php
session_start();

// Set timezone ke WIB
date_default_timezone_set('Asia/Jakarta');

// Hubungkan ke file koneksi
include '../config/koneksi.php';
global $koneksi;

// Proteksi halaman: Pastikan hanya Admin yang bisa mengakses
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = '';
$sukses = '';

// PROSES INPUT DATA
if (isset($_POST['tambah_user'])) {
    $role     = $_POST['role']; // Nilai: 'petugas' atau 'admin'
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, str_replace(' ', '', $_POST['username']));
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);

    if (!empty($role) && !empty($nama) && !empty($username) && !empty($password)) {
        if ($role === 'petugas') {
            // 1. Cek duplikasi username di tabel petugas
            $cek_user = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username = '$username'");
            if (mysqli_num_rows($cek_user) > 0) {
                $error = "Username petugas sudah digunakan!";
            } else {
                // 2. Query Insert ke tabel petugas
                $query = "INSERT INTO petugas (nama_petugas, username, password, no_hp, email) 
                          VALUES ('$nama', '$username', '$password', '$no_hp', '$email')";
            }

        } else if ($role === 'admin') {
            // 1. Cek duplikasi username di tabel admin
            $cek_user = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
            if (mysqli_num_rows($cek_user) > 0) {
                $error = "Username admin sudah digunakan!";
            } else {
                // 2. Query Insert ke tabel admin
                $query = "INSERT INTO admin (nama_admin, username, password, no_hp, email) 
                          VALUES ('$nama', '$username', '$password', '$no_hp', '$email')";
            }
        }

        // Eksekusi query ke database jika tidak ada error validasi di atas
        if (empty($error)) {
            if (mysqli_query($koneksi, $query)) {
                $sukses = "Data akun baru berhasil ditambahkan!";
                // Opsional: Redirect otomatis setelah 1.5 detik menggunakan Javascript
                echo "<script>setTimeout(function(){ window.location='user.php'; }, 1500);</script>";
            } else {
                $error = "Gagal menambahkan data: " . mysqli_error($koneksi);
            }
        }
    } else {
        $error = "Semua kolom input wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun - Si Pesat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-light: #059669;
            --neutral-bg: #f4f7f6;
            --text-main: #1f2937;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--neutral-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 0;
        }

        .wrapper {
            width: 100%;
            max-width: 540px;
            padding: 0 15px;
        }

        /* PREMIUM CARD STYLE */
        .card-premium {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(6, 78, 59, 0.04);
            padding: 40px 35px 35px 35px;
            position: relative;
            overflow: hidden;
        }

        /* Garis Gradasi Atas Card */
        .card-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--emerald-dark), var(--emerald-light));
        }

        /* TOMBOL CLOSE (X) DI KANAN ATAS */
        .btn-close-custom {
            position: absolute;
            top: 24px;
            right: 24px;
            width: 36px;
            height: 36px;
            background-color: #f3f4f6;
            color: #6b7280;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.2s ease-in-out;
            z-index: 10;
        }

        .btn-close-custom:hover {
            background-color: #fee2e2;
            color: #dc2626;
            transform: rotate(90deg);
        }

        .card-title-group h4 {
            color: var(--text-main);
            font-weight: 700;
            letter-spacing: -0.5px;
            padding-right: 35px;
        }

        /* FORM INPUT CUSTOM STYLE */
        .form-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .form-group-custom label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 8px;
            display: block;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i.fa-user-shield,
        .input-icon-wrapper i.fa-user,
        .input-icon-wrapper i.fa-id-badge,
        .input-icon-wrapper i.fa-lock,
        .input-icon-wrapper i.fa-phone,
        .input-icon-wrapper i.fa-envelope {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            transition: color 0.2s;
            pointer-events: none; /* Supaya klik tidak menghalangi input */
        }

        .form-control-custom {
            width: 100%;
            padding: 13px 16px 13px 46px;
            background-color: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        /* Ruang tambahan di sebelah kanan khusus untuk kolom password agar teks tidak menumpuk dengan ikon mata */
        .input-password-custom {
            padding-right: 46px;
        }

        /* Style Khusus Ikon Mata di Sebelah Kanan Atas Input */
        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            font-size: 1rem;
            transition: color 0.2s;
            z-index: 10;
        }

        .toggle-password:hover {
            color: var(--emerald-light);
        }

        /* Khusus Select Tag agar tinggi & icon sejajar */
        select.form-control-custom {
            padding-right: 30px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 12px 12px;
        }

        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: var(--emerald-light);
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1);
            outline: none;
        }

        .form-control-custom:focus + i {
            color: var(--emerald-light);
        }

        /* SUBMIT BUTTON GRAPHIC */
        .btn-submit-premium {
            background: linear-gradient(135deg, var(--emerald-dark) 0%, #043629 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 1rem;
            padding: 14px;
            border-radius: 14px;
            border: none;
            box-shadow: 0 4px 20px rgba(6, 78, 59, 0.2);
            transition: all 0.2s ease;
        }

        .btn-submit-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(6, 78, 59, 0.3);
            color: #ffffff;
        }

        .btn-submit-premium:active {
            transform: translateY(1px);
        }

        .alert-custom {
            border: none;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 12px 16px;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="card card-premium">

            <a href="user.php" class="btn-close-custom" title="Batal dan Kembali">
                <i class="fa-solid fa-xmark"></i>
            </a>

            <div class="card-title-group mb-4">
                <h4>Tambah Akun Baru</h4>
                <p class="text-muted small mb-0">Daftarkan otentikasi hak akses akun internal sistem yang baru.</p>
            </div>

            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger alert-custom text-center mb-4" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $error; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($sukses)) : ?>
                <div class="alert alert-success alert-custom text-center mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= $sukses; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">

                <div class="form-group-custom">
                    <label>Akses Level / Role Akun</label>
                    <div class="input-icon-wrapper">
                        <select name="role" class="form-control-custom" required>
                            <option value="" disabled selected hidden>Pilih level role...</option>
                            <option value="petugas">Petugas Lapangan</option>
                            <option value="admin">Administrator (Admin)</option>
                        </select>
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Nama Lengkap</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="nama" required placeholder="Masukkan nama lengkap..." autocomplete="off">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Username Baru</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="username" required placeholder="Buat username tanpa spasi..." autocomplete="off">
                        <i class="fa-solid fa-id-badge"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Password Akun</label>
                    <div class="input-icon-wrapper">
                        <input type="password" class="form-control-custom input-password-custom" name="password" id="adminPassInput" required placeholder="Buat password sandi kuat...">
                        <i class="fa-solid fa-lock"></i>
                        <i class="fa-solid fa-eye-slash toggle-password" id="btnToggleAdminPass"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Nomor HP / Telepon</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="no_hp" required placeholder="Contoh: 081234567xxx" autocomplete="off">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                </div>

                <div class="form-group-custom mb-5">
                    <label>Alamat Email Resmi</label>
                    <div class="input-icon-wrapper">
                        <input type="email" class="form-control-custom" name="email" required placeholder="Contoh: user@sipesat.com" autocomplete="off">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" name="tambah_user" class="btn btn-submit-premium">
                        Daftarkan Akun Baru
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const btnToggleAdminPass = document.getElementById('btnToggleAdminPass');
        const adminPassInput = document.getElementById('adminPassInput');

        btnToggleAdminPass.addEventListener('click', function () {
            // Tukar tipe atribut input
            const type = adminPassInput.getAttribute('type') === 'password' ? 'text' : 'password';
            adminPassInput.setAttribute('type', type);
            
            // Ubah grafis ikon mata font awesome
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>