<?php
session_start();
include '../config/koneksi.php';
global $koneksi;

// Proteksi Halaman: Hanya boleh diakses jika sudah login sebagai Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id_admin_session = $_SESSION['id_admin'] ?? null;

// Ambil Nama Admin dari Database
$query_admin = mysqli_query($koneksi, "SELECT nama_admin FROM admin WHERE id_admin='$id_admin_session'");
$data_admin  = mysqli_fetch_assoc($query_admin);

// Solusi: Ambil data dari query database, jika gagal/kosong baru fallback ke session atau text default
$nama_admin  = $data_admin['nama_admin'] ?? $_SESSION['nama_admin'] ?? 'Admin';

// 0. Hitung Total Admin (KARTU BARU)
$query_total_admin = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM admin");
$data_total_admin  = mysqli_fetch_assoc($query_total_admin);
$total_admin_sistem = $data_total_admin['total'];

// 1. Hitung Total Laporan Masuk
$query_laporan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan");
$data_laporan  = mysqli_fetch_assoc($query_laporan);
$total_laporan = $data_laporan['total'];

// 2. Hitung Total Petugas
$query_petugas = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM petugas");
$data_petugas  = mysqli_fetch_assoc($query_petugas);
$total_petugas = $data_petugas['total'];

// 3. Hitung Total Masyarakat
$query_warga   = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM masyarakat");
$data_warga    = mysqli_fetch_assoc($query_warga);
$total_warga   = $data_warga['total'];

// 4. Ambil 3 Laporan Terbaru untuk Preview di Dashboard
$query_preview_laporan = mysqli_query($koneksi, "SELECT * FROM laporan ORDER BY id_laporan DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Admin - Si Pesat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --emerald-dark: #064e3b;
            --neutral-bg: #f4f7f6;
            --text-main: #1f2937;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--neutral-bg);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* SIDEBAR DESKTOP */
        .sidebar {
            background: linear-gradient(180deg, var(--emerald-dark) 0%, #043629 100%);
            min-height: 100vh;
            color: #ffffff;
            z-index: 1030;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 5px;
            text-decoration: none;
            display: block;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
        }

        .btn-sidebar-logout {
            color: #fee2e2 !important;
            background-color: #064e3b;
            border: 1px solid rgba(255, 255, 255, 0.19);
            padding: 12px 20px;
            border-radius: 10px;
            display: block;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-sidebar-logout:hover {
            background-color: #dc2626;
            color: #ffffff !important;
        }

        /* SIDEBAR HP (OFFCANVAS) */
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

        .offcanvas .nav-link:hover,
        .offcanvas .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        /* TOMBOL HAMBURGER GARIS TIGA */
        .btn-emerald {
            background-color: var(--emerald-dark);
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            transition: all 0.2s;
        }

        .btn-emerald:hover {
            background-color: #043629;
            color: white;
        }

        /* CARD STYLING */
        .stat-card {
            border: none;
            border-radius: 15px;
            padding: 20px 24px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(6, 78, 59, 0.03);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        /* Border khusus warna merah untuk Admin */
        .border-admin {
            border-left: 5px solid #dc2626;
        }

        .border-laporan {
            border-left: 5px solid #059669;
        }

        .border-petugas {
            border-left: 5px solid #2563eb;
        }

        .border-warga {
            border-left: 5px solid #d97706;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        /* Background kotak icon merah untuk Admin */
        .bg-box-admin {
            background-color: #fef2f2;
            color: #dc2626;
        }

        .bg-box-1 {
            background-color: #ecfdf5;
            color: #059669;
        }

        .bg-box-2 {
            background-color: #eff6ff;
            color: #2563eb;
        }

        .bg-box-3 {
            background-color: #fef3c7;
            color: #d97706;
        }

        /* BAGIAN BAWAH CARD */
        .sub-card {
            background: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(6, 78, 59, 0.03);
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 0.9rem;
            color: #4b5563;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-proses {
            background-color: #fef3c7;
            color: #d97706;
        }

        .badge-menunggu {
            background-color: #e2e8f0;
            color: #475569;
        }

        .badge-ditolak {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .shortcut-item {
            border: none;
            padding: 12px 15px;
            border-radius: 10px !important;
            margin-bottom: 8px;
            background-color: #f8f9fa;
            color: #374151;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .shortcut-item:hover {
            background-color: #ecfdf5;
            color: #064e3b;
            padding-left: 20px;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 sidebar p-4 d-flex flex-column justify-content-between position-fixed h-100 d-none d-md-flex">
                <div>
                    <h4 class="fw-bold text-white mb-4">Si Pesat <i class="fa-solid fa-bullhorn ms-2"></i></h4>
                    <hr class="text-white-50">
                    <ul class="nav flex-column mt-2">
                        <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="user.php"><i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
                        <li class="nav-item"><a class="nav-link" href="laporan.php"><i class="fa-solid fa-file-lines me-2"></i> Data Laporan</a></li>
                    </ul>
                </div>
                <a href="../logout.php" class="btn-sidebar-logout text-center" onclick="return confirm('Keluar dari Panel Admin?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
            </div>

            <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
                <div class="offcanvas-header p-4">
                    <h5 class="offcanvas-title fw-bold text-white">Si Pesat <i class="fa-solid fa-bullhorn ms-2"></i></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body p-4 d-flex flex-column justify-content-between">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="user.php"><i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
                        <li class="nav-item"><a class="nav-link" href="laporan.php"><i class="fa-solid fa-file-lines me-2"></i> Data Laporan</a></li>
                    </ul>
                    <a href="../logout.php" class="btn-sidebar-logout text-center mt-4" onclick="return confirm('Keluar dari Panel Admin?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
                </div>
            </div>

            <div class="col-12 col-md-9 col-lg-10 ms-md-auto p-3 p-md-5">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark mb-1">Selamat Datang, <?= htmlspecialchars($nama_admin); ?>!</h2>
                        <p class="text-muted small d-none d-sm-block mb-0">Panel kontrol utama aplikasi pelayanan & pengaduan masyarakat.</p>
                    </div>
                    <button class="btn btn-emerald d-md-none px-3 ms-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>

                <div class="row g-4 mb-5">
                    
                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="laporan.php" class="card stat-card border-laporan text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small fw-semibold mb-1">TOTAL PENGADUAN</p>
                                    <h3 class="fw-bold text-dark mb-0"><?= $total_laporan; ?></h3>
                                </div>
                                <div class="icon-box bg-box-1">
                                    <i class="fa-solid fa-envelope-open-text"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="user.php" class="card stat-card border-admin text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small fw-semibold mb-1">TOTAL ADMIN</p>
                                    <h3 class="fw-bold text-dark mb-0"><?= $total_admin_sistem; ?></h3>
                                </div>
                                <div class="icon-box bg-box-admin">
                                    <i class="fa-solid fa-user-gear"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="user.php" class="card stat-card border-petugas text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small fw-semibold mb-1">TOTAL PETUGAS</p>
                                    <h3 class="fw-bold text-dark mb-0"><?= $total_petugas; ?></h3>
                                </div>
                                <div class="icon-box bg-box-2">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="user.php" class="card stat-card border-warga text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small fw-semibold mb-1">TOTAL MASYARAKAT</p>
                                    <h3 class="fw-bold text-dark mb-0"><?= $total_warga; ?></h3>
                                </div>
                                <div class="icon-box bg-box-3">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-lg-8">
                        <div class="card sub-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-dark mb-0">Pengaduan Masuk Terbaru</h5>
                                <a href="laporan.php" class="btn btn-sm btn-outline-success border-0 fw-semibold rounded-pill">Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i></a>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle text-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul Laporan</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        if (mysqli_num_rows($query_preview_laporan) > 0) {
                                            while ($row = mysqli_fetch_assoc($query_preview_laporan)) :

                                                $tanggal_asli = $row['tanggal_laporan'] ?? $row['tgl_pengaduan'] ?? date('Y-m-d');

                                                $status_raw = $row['status_laporan'] ?? $row['status'] ?? '0';
                                                $status_db  = strtolower($status_raw);

                                                $status_badge = '<span class="badge badge-status badge-menunggu">Menunggu</span>';

                                                if ($status_db === 'proses' || $status_db === 'diproses') {
                                                    $status_badge = '<span class="badge badge-status badge-proses">Diproses</span>';
                                                } elseif ($status_db === 'selesai') {
                                                    $status_badge = '<span class="badge badge-status badge-selesai">Selesai</span>';
                                                } elseif ($status_db === 'ditolak') {
                                                    $status_badge = '<span class="badge badge-status badge-ditolak">Ditolak</span>';
                                                }
                                        ?>
                                                <tr>
                                                    <td class="text-muted small"><?= $no++; ?></td>
                                                    <td class="fw-semibold text-start text-dark"><?= htmlspecialchars($row['judul_laporan'] ?? 'Tidak ada judul'); ?></td>
                                                    <td class="small text-muted"><?= date('d M Y', strtotime($tanggal_asli)); ?></td>
                                                    <td><?= $status_badge; ?></td>
                                                </tr>
                                        <?php
                                            endwhile;
                                        } else {
                                            echo '<tr><td colspan="4" class="text-muted py-3">Belum ada laporan masuk terbaru.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
                        <div class="card sub-card p-4">
                            <h5 class="fw-bold text-dark mb-3">Tindakan Cepat</h5>
                            <div class="list-group">
                                <a href="tambah_petugas.php" class="list-group-item list-group-item-action shortcut-item">
                                    <i class="fa-solid fa-user-plus me-2 text-dark"></i> Tambah Petugas Baru
                                </a>
                                <a href="user.php" class="list-group-item list-group-item-action shortcut-item">
                                    <i class="fa-solid fa-users-gear me-2 text-dark"></i> Kelola Data Pengguna
                                </a>
                                <a href="laporan.php" class="list-group-item list-group-item-action shortcut-item">
                                    <i class="fa-solid fa-database me-2 text-dark"></i> Data Seluruh Laporan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>