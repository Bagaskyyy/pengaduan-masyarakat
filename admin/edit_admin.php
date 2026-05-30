<?php
session_start();
include '../config/koneksi.php';
global $koneksi;

// 1. Proteksi Halaman: Wajib login sebagai admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = '';
$sukses = '';

// 2. Ambil ID Admin dari URL (Method GET)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: user.php");
    exit;
}

$id_admin = mysqli_real_escape_string($koneksi, $_GET['id']);

// 3. Query ambil data lama admin
$query_tampil = mysqli_query($koneksi, "SELECT * FROM admin WHERE id_admin = '$id_admin'");
if (mysqli_num_rows($query_tampil) === 0) {
    header("Location: user.php");
    exit;
}
$data_admin = mysqli_fetch_assoc($query_tampil);

// 4. Proses Update Data Admin
if (isset($_POST['update'])) {
    $nama_admin   = mysqli_real_escape_string($koneksi, trim($_POST['nama_admin']));
    $username     = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $no_hp        = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));
    $password_baru = trim($_POST['password']);

    if (!empty($nama_admin) && !empty($username) && !empty($no_hp)) {

        // Cek apakah username kembar dengan admin lain
        $cek_username = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username' AND id_admin != '$id_admin'");

        if (mysqli_num_rows($cek_username) > 0) {
            $error = "Username sudah digunakan oleh administrator lain!";
        } else {

            if (!empty($password_baru)) {
                $password_final = $password_baru;
                $query_update = "UPDATE admin SET 
                                 nama_admin = '$nama_admin', 
                                 username = '$username', 
                                 password = '$password_final', 
                                 no_hp = '$no_hp'
                                 WHERE id_admin = '$id_admin'";
            } else {
                $query_update = "UPDATE admin SET 
                                 nama_admin = '$nama_admin', 
                                 username = '$username', 
                                 no_hp = '$no_hp'
                                 WHERE id_admin = '$id_admin'";
            }

            if (mysqli_query($koneksi, $query_update)) {
                $sukses = "Data administrator berhasil diperbarui!";
                echo "<script>setTimeout(function(){ window.location='user.php'; }, 1500);</script>";

                // Jika admin yang sedang login mengedit dirinya sendiri, perbarui data session real-time
                if ($_SESSION['id_admin'] == $id_admin) {
                    $_SESSION['nama_admin'] = $nama_admin;
                    $_SESSION['username']   = $username;
                }

                // Refresh data form
                $query_tampil = mysqli_query($koneksi, "SELECT * FROM admin WHERE id_admin = '$id_admin'");
                $data_admin = mysqli_fetch_assoc($query_tampil);
            } else {
                $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
            }
        }
    } else {
        $error = "Semua kolom (kecuali password) wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin - Si Pesat</title>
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
            padding: 20px 0;
        }

        .wrapper {
            width: 100%;
            max-width: 520px;
            padding: 0 15px;
        }

        /* PREMIUM CARD EDIT */
        .card-premium {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(6, 78, 59, 0.04);
            padding: 40px 35px 35px 35px;
            position: relative;
            overflow: hidden;
        }

        /* Aksesoris Garis Estetik Atas Card */
        .card-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--emerald-dark), var(--emerald-light));
        }

        /* TOMBOL CLOSE (X) DI KANAN ATAS CARD */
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

        /* INPUT FIELD DESIGN STYLE */
        .form-group-custom {
            position: relative;
            margin-bottom: 22px;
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

        /* Batasi efek agar pointer-events none tidak merusak klik pada ikon mata */
        .input-icon-wrapper i.fa-user,
        .input-icon-wrapper i.fa-id-badge,
        .input-icon-wrapper i.fa-phone,
        .input-icon-wrapper i.fa-lock {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            transition: color 0.2s;
            pointer-events: none;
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

        /* Ruang khusus di sebelah kanan input agar teks password tidak menabrak ikon mata */
        .input-password-custom {
            padding-right: 46px;
        }

        /* Desain Khusus Pemosisian Ikon Mata */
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

        .form-control-custom:focus+i {
            color: var(--emerald-light);
        }

        /* SUBMIT BUTTON */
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
                <h4>Edit Akun Admin</h4>
                <p class="text-muted small mb-0">Perbarui hak akses tingkatan administrator sistem.</p>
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
                    <label>Nama Lengkap Admin</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="nama_admin"
                            value="<?= htmlspecialchars($data_admin['nama_admin']); ?>" required placeholder="Masukkan nama admin...">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Username Sistem</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="username"
                            value="<?= htmlspecialchars($data_admin['username']); ?>" required placeholder="Masukkan username admin...">
                        <i class="fa-solid fa-id-badge"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>No. HP / Telepon Aktif</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="no_hp"
                            value="<?= htmlspecialchars($data_admin['no_hp']); ?>" required placeholder="Contoh: 081234567xxx">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                </div>

                <div class="form-group-custom mb-5">
                    <label>Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diubah)</span></label>
                    <div class="input-icon-wrapper">
                        <input type="password" class="form-control-custom input-password-custom" name="password" id="adminPassInput" placeholder="••••••••••••">
                        <i class="fa-solid fa-lock"></i>
                        <i class="fa-solid fa-eye-slash toggle-password" id="btnToggleAdminPass"></i>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" name="update" class="btn btn-submit-premium">
                        Simpan Perubahan Admin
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
            // Mengubah type input
            const type = adminPassInput.getAttribute('type') === 'password' ? 'text' : 'password';
            adminPassInput.setAttribute('type', type);
            
            // Toggle class ikon mata (Font Awesome 6)
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>