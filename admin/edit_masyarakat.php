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

// 2. Ambil NIK Masyarakat dari URL (Method GET)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: user.php");
    exit;
}

$nik_param = mysqli_real_escape_string($koneksi, $_GET['id']);

// 3. Query ambil data lama masyarakat
$query_tampil = mysqli_query($koneksi, "SELECT * FROM masyarakat WHERE nik = '$nik_param'");
if (mysqli_num_rows($query_tampil) === 0) {
    header("Location: user.php");
    exit;
}
$data_warga = mysqli_fetch_assoc($query_tampil);

// 4. Proses Update Data Masyarakat
if (isset($_POST['update'])) {
    $nama         = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $username     = mysqli_real_escape_string($koneksi, str_replace(' ', '', $_POST['username']));
    $no_hp        = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));
    $alamat       = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
    $password_baru = trim($_POST['password']);

    if (!empty($nama) && !empty($username) && !empty($no_hp) && !empty($alamat)) {

        // Cek apakah username kembar dengan warga lain
        $cek_username = mysqli_query($koneksi, "SELECT * FROM masyarakat WHERE username = '$username' AND nik != '$nik_param'");

        if (mysqli_num_rows($cek_username) > 0) {
            $error = "Username sudah digunakan oleh warga lain!";
        } else {

            // Jika password baru diisi, ikut diupdate. Jika kosong, pakai password lama.
            if (!empty($password_baru)) {
                $query_update = "UPDATE masyarakat SET 
                                 nama = '$nama', 
                                 username = '$username', 
                                 password = '$password_baru', 
                                 no_hp = '$no_hp',
                                 alamat = '$alamat'
                                 WHERE nik = '$nik_param'";
            } else {
                $query_update = "UPDATE masyarakat SET 
                                 nama = '$nama', 
                                 username = '$username', 
                                 no_hp = '$no_hp',
                                 alamat = '$alamat'
                                 WHERE nik = '$nik_param'";
            }

            if (mysqli_query($koneksi, $query_update)) {
                $sukses = "Data masyarakat berhasil diperbarui!";
                echo "<script>setTimeout(function(){ window.location='user.php'; }, 1500);</script>";

                // Refresh data form agar langsung singkron di layar
                $query_tampil = mysqli_query($koneksi, "SELECT * FROM masyarakat WHERE nik = '$nik_param'");
                $data_warga = mysqli_fetch_assoc($query_tampil);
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
    <title>Edit Masyarakat - Si Pesat</title>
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

        /* PREMIUM CARD DESIGN */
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

        /* FORM FIELD LAYOUT STYLING */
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
        .input-icon-wrapper i.fa-phone,
        .input-icon-wrapper i.fa-lock,
        .input-icon-wrapper i.textarea-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            transition: color 0.2s;
            pointer-events: none;
        }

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

        /* ACTIONS BUTTON */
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
                <h4>Edit Data Warga</h4>
                <p class="text-muted small mb-0">Perbarui rincian profil data masyarakat.</p>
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
                        <input type="text" class="form-control-custom"
                            value="<?= htmlspecialchars($data_warga['nik']); ?>" readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Nama Lengkap</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="nama"
                            value="<?= htmlspecialchars($data_warga['nama']); ?>" required placeholder="Nama lengkap...">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Username Akses</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="username"
                            value="<?= htmlspecialchars($data_warga['username']); ?>" required placeholder="Username...">
                        <i class="fa-solid fa-id-badge"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Nomor HP / Telepon</label>
                    <div class="input-icon-wrapper">
                        <input type="text" class="form-control-custom" name="no_hp"
                            value="<?= htmlspecialchars($data_warga['no_hp']); ?>" required placeholder="Nomor kontak aktif...">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label>Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diganti)</span></label>
                    <div class="input-icon-wrapper">
                        <input type="password" class="form-control-custom input-password-custom" name="password" id="wargaPassInput" placeholder="••••••••••••">
                        <i class="fa-solid fa-lock"></i>
                        <i class="fa-solid fa-eye-slash toggle-password" id="btnToggleWargaPass"></i>
                    </div>
                </div>

                <div class="form-group-custom mb-5">
                    <label>Alamat Rumah / Domisili</label>
                    <div class="input-icon-wrapper">
                        <textarea class="form-control-custom" name="alamat" rows="3" required placeholder="Alamat domisili warga..."><?= htmlspecialchars($data_warga['alamat']); ?></textarea>
                        <i class="fa-solid fa-location-dot textarea-icon"></i>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" name="update" class="btn btn-submit-premium">
                        Simpan Pembaruan Data Warga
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
            // Mengubah type input dari password ke text atau sebaliknya
            const type = wargaPassInput.getAttribute('type') === 'password' ? 'text' : 'password';
            wargaPassInput.setAttribute('type', type);
            
            // Toggle class ikon mata (Font Awesome 6)
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>