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

// PROSES INPUT DATA MASYARAKAT
if (isset($_POST['tambah_masyarakat'])) {
    $nik      = mysqli_real_escape_string($koneksi, trim($_POST['nik']));
    $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $username = mysqli_real_escape_string($koneksi, str_replace(' ', '', $_POST['username']));
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $alamat   = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
    $no_hp    = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));

    if (!empty($nik) && !empty($nama) && !empty($username) && !empty($password)) {
        
        // 1. Cek duplikasi NIK di tabel masyarakat
        $cek_nik = mysqli_query($koneksi, "SELECT * FROM masyarakat WHERE nik = '$nik'");
        
        // 2. Cek duplikasi Username di tabel masyarakat
        $cek_user = mysqli_query($koneksi, "SELECT * FROM masyarakat WHERE username = '$username'");

        if (mysqli_num_rows($cek_nik) > 0) {
            $error = "Gagal! NIK tersebut sudah terdaftar di sistem.";
        } elseif (mysqli_num_rows($cek_user) > 0) {
            $error = "Gagal! Username sudah digunakan oleh warga lain.";
        } else {
            // 3. Query Insert sesuai dengan kolom di database (nik, nama, username, password, alamat, no_hp, email)
            $query = "INSERT INTO masyarakat (nik, nama, username, password, alamat, no_hp, email) 
                      VALUES ('$nik', '$nama', '$username', '$password', '$alamat', '$no_hp', '$email')";
            
            if (mysqli_query($koneksi, $query)) {
                $sukses = "Data masyarakat baru berhasil ditambahkan!";
                echo "<script>setTimeout(function(){ window.location='user.php'; }, 1500);</script>";
            } else {
                $error = "Gagal menambahkan data: " . mysqli_error($koneksi);
            }
        }
    } else {
        $error = "Kolom NIK, Nama, Username, dan Password wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Masyarakat - Si Pesat</title>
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

        .input-icon-wrapper i.fa-id-card,
        .input-icon-wrapper i.fa-user,
        .input-icon-wrapper i.fa-id-badge,
        .input-icon-wrapper i.fa-lock,
        .input-icon-wrapper i.fa-phone,
        .input-icon-wrapper i.fa-envelope,
        .input-icon-wrapper i.fa-location-dot {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            transition: color 0.2s;
            pointer-events: none;
        }

        /* Ikon khusus untuk textarea agar posisinya di atas */
        .input-icon-wrapper i.textarea-icon {
            top: 20px;
            transform: none;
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
                <h4>Tambah Data Warga</h4>
                <p class="text-muted small mb-0">Registrasikan data masyarakat baru ke dalam pangkalan data sistem.</p>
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
                    <label>Nomor Induk Kependudukan (NIK)</label>
                    <div class="input-icon-wrapper">
                        <input type="number" class="form-control-custom" name="nik" required placeholder="Masukkan 16 digit NIK..." autocomplete="off">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Nama Lengkap</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="nama" required placeholder="Masukkan nama lengkap sesuai KTP..." autocomplete="off">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Username Warga</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="username" required placeholder="Buat nama pengguna unik..." autocomplete="off">
                        <i class="fa-solid fa-id-badge"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Password Akun</label>
                    <div class="input-icon-wrapper">
                        <input type="password" class="form-control-custom input-password-custom" name="password" id="wargaPassInput" required placeholder="Buat kata sandi akun...">
                        <i class="fa-solid fa-lock"></i>
                        <i class="fa-solid fa-eye-slash toggle-password" id="btnToggleWargaPass"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Nomor HP / Telepon</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="no_hp" required placeholder="Contoh: 08224400xxxx" autocomplete="off">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Alamat Email</label>
                    <div class="input-icon-wrapper">
                        <input type="email" class="form-control-custom" name="email" required placeholder="Contoh: warga@email.com" autocomplete="off">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group-custom mb-5">
                    <label>Alamat Tempat Tinggal</label>
                    <div class="input-icon-wrapper">
                        <textarea class="form-control-custom" name="alamat" rows="3" required placeholder="Tuliskan alamat lengkap domisili saat ini..."></textarea>
                        <i class="fa-solid fa-location-dot textarea-icon"></i>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" name="tambah_masyarakat" class="btn btn-submit-premium">
                        Daftarkan Warga Baru
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const btnToggleWargaPass = document.getElementById('btnToggleWargaPass');
        const wargaPassInput = document.getElementById('wargaPassInput');

        btnToggleWargaPass.addEventListener('click', function () {
            // Tukar tipe atribut input
            const type = wargaPassInput.getAttribute('type') === 'password' ? 'text' : 'password';
            wargaPassInput.setAttribute('type', type);
            
            // Ubah grafis ikon mata font awesome
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>