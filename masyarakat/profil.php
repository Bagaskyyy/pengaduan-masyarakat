<?php
session_start();
// Mundur 1 folder untuk mengambil file koneksi
include '../config/koneksi.php';
global $koneksi;

// Proteksi halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../login.php");
    exit;
}

$id_masyarakat = $_SESSION['id_user'];

// Ambil data masyarakat terbaru dari database (Sesuaikan nama primary key)
$query_user = mysqli_query($koneksi, "SELECT * FROM masyarakat WHERE id_masyarakat = '$id_masyarakat'");
$data_user  = mysqli_fetch_assoc($query_user);

// PROSES UPDATE PROFIL & PASSWORD
if (isset($_POST['update_profil'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['no_hp']); // DISESUAIKAN: telp -> no_hp
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']); // BONUS: Tambah edit alamat
    $password_baru = $_POST['password_baru'];
    
    // Cek apakah user ingin mengganti password atau tidak
    if (!empty($password_baru)) {
        // DISESUAIKAN: Menghapus fungsi md5() karena database menyimpan plain text
        $password_fix = mysqli_real_escape_string($koneksi, $password_baru);
        $query_update = "UPDATE masyarakat SET nama='$nama', username='$username', no_hp='$no_hp', alamat='$alamat', password='$password_fix' WHERE id_masyarakat='$id_masyarakat'";
    } else {
        // Jika password dikosongkan (hanya update data diri saja)
        $query_update = "UPDATE masyarakat SET nama='$nama', username='$username', no_hp='$no_hp', alamat='$alamat' WHERE id_masyarakat='$id_masyarakat'";
    }
    
    if (mysqli_query($koneksi, $query_update)) {
        // Perbarui session nama agar infobar langsung berganti secara realtime
        $_SESSION['nama'] = $nama;
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    } else {
        echo "Gagal memperbarui profil: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Si Pesat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-light: #0f766e;
            --neutral-bg: #f4f7f6;
            --text-main: #1f2937;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--neutral-bg);
            color: var(--text-main);
            min-height: 100vh;
        }
        
        /* SIDEBAR DESKTOP */
        .sidebar {
            background: linear-gradient(180deg, var(--emerald-dark) 0%, #043629 100%);
            min-height: 100vh;
            color: #ffffff;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            z-index: 1030;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 5px;
            transition: all 0.2s;
            text-decoration: none;
            display: block;
        }
        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
        }
        
        .btn-sidebar-logout {
            color: #fee2e2 !important;
            background-color: #064e3b;
            border: 1px solid rgba(255, 255, 255, 0.19);
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 10px;
            display: block;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-sidebar-logout:hover {
            color: #ffffff !important;
            background-color: #dc2626;
            border-color: #dc2626;
        }
        
        /* SIDEBAR HP */
        .offcanvas {
            background: linear-gradient(180deg, var(--emerald-dark) 0%, #043629 100%);
            color: white;
            max-width: 280px !important;
        }
        .offcanvas .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            padding: 12px 15px;
            border-radius: 10px;
            display: block;
            text-decoration: none;
            margin-bottom: 5px;
        }
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .main-card {
            background: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 4px 20px rgba(6, 78, 59, 0.03);
        }

        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
        }
        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: var(--emerald-light);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15);
        }

        .btn-emerald {
            background-color: var(--emerald-dark);
            color: white;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            transition: all 0.2s;
        }
        .btn-emerald:hover { background-color: #043629; color: white; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-12 col-md-3 col-lg-2 sidebar p-4 d-flex flex-column justify-content-between position-fixed h-100 d-none d-md-flex">
            <div>
                <div class="d-flex align-items-center mb-4 px-2">
                    <h4 class="fw-bold m-0 text-white">Si Pesat <i class="fa-solid fa-bullhorn ms-2"></i></h4>
                </div>
                <hr class="text-white-50">
                
                <ul class="nav flex-column mt-4">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fa-solid fa-gauge me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profil.php">
                            <i class="fa-solid fa-user-gear me-2"></i> Profil Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="panduan.php">
                            <i class="fa-solid fa-circle-info me-2"></i> Alur & Panduan
                        </a>
                    </li>
                </ul>
            </div>
            <div>
                <hr class="text-white-50">
                <a href="../logout.php" class="btn-sidebar-logout text-center" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                </a>
            </div>
        </div>

        <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
            <div class="offcanvas-header p-4">
                <div class="d-flex align-items-center">
                    <h5 class="fw-bold m-0 text-white">Si Pesat <i class="fa-solid fa-bullhorn ms-2"></i></h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <ul class="nav flex-column mt-2">
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="dashboard.php">
                                <i class="fa-solid fa-gauge me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-white" href="profil.php">
                                <i class="fa-solid fa-user-gear me-2"></i> Profil Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="panduan.php">
                                <i class="fa-solid fa-circle-info me-2"></i> Alur & Panduan
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <hr class="text-white-50">
                    <a href="../logout.php" class="btn-sidebar-logout text-center w-100" onclick="return confirm('Apakah Anda yakin?')">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-9 col-lg-10 ms-auto p-4 p-md-5">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold m-0 text-dark">Pengaturan Profil</h2>
                    <p class="text-muted small d-none d-sm-block m-0">Kelola informasi data diri dan keamanan akun Anda.</p>
                </div>
                <button class="btn btn-emerald d-md-none px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>

            <div class="card main-card p-4 p-md-5">
                <div class="row">
                    <div class="col-12 col-lg-3 text-center mb-4 mb-lg-0">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 100px; height: 100px;">
                            <i class="fa-solid fa-user-shield fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($data_user['nama']); ?></h5>
                        <span class="badge bg-success bg-opacity-15 text-white rounded-pill px-3 py-1 small fw-bold">MASYARAKAT</span>
                    </div>

                    <div class="col-12 col-lg-9">
                        <form action="" method="POST">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Nomor Induk Kependudukan (NIK)</label>
                                    <input type="text" class="form-control form-control-custom bg-secondary-subtle text-muted" value="<?= htmlspecialchars($data_user['nik']); ?>" readonly>
                                    <div class="form-text text-danger" style="font-size: 0.75rem;"><i class="fa-solid fa-lock me-1"></i> NIK bersifat permanen.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control form-control-custom" value="<?= htmlspecialchars($data_user['nama']); ?>" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Username Akun</label>
                                    <input type="text" name="username" class="form-control form-control-custom" value="<?= htmlspecialchars($data_user['username']); ?>" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Nomor HP / WhatsApp</label>
                                    <input type="text" name="no_hp" class="form-control form-control-custom" value="<?= htmlspecialchars($data_user['no_hp']); ?>" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-muted">Alamat Tempat Tinggal</label>
                                    <textarea name="alamat" class="form-control form-control-custom" rows="2" required><?= htmlspecialchars($data_user['alamat']); ?></textarea>
                                </div>

                                <div class="col-12">
                                    <hr class="my-3 text-muted opacity-25">
                                    <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-key text-success me-2"></i>Keamanan Sandi</h5>
                                    <p class="text-muted small mb-3">Kosongkan kolom di bawah jika tidak ingin mengubah password lama.</p>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Kata Sandi Baru</label>
                                    <input type="password" name="password_baru" class="form-control form-control-custom" placeholder="Ketik sandi baru disini...">
                                </div>
                            </div>

                            <div class="mt-4 pt-2 text-end">
                                <button type="submit" name="update_profil" class="btn btn-emerald px-5 shadow-sm">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>