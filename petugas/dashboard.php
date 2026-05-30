<?php
session_start();
// Mundur 1 folder untuk mengambil file koneksi
include '../config/koneksi.php';
global $koneksi;

// Proteksi halaman: Pastikan yang masuk adalah petugas atau admin
if (!isset($_SESSION['login']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit;
}

$nama_petugas = $_SESSION['nama'];

// HITUNG STATISTIK KESELURUHAN
$count_total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan"))['total'];
$count_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE status_laporan='0' OR status_laporan='Menunggu'"))['total'];
$count_proses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE status_laporan='diproses'"))['total'];
$count_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE status_laporan='selesai'"))['total'];

// AMBIL SEMUA PENGADUAN DARI TABEL LAPORAN + NAMA MASYARAKAT (JOIN TABEL)
$query_laporan = "SELECT laporan.*, masyarakat.nama AS nama_warga 
                  FROM laporan 
                  JOIN masyarakat ON laporan.id_masyarakat = masyarakat.id_masyarakat 
                  ORDER BY laporan.id_laporan DESC";
$tampil_laporan = mysqli_query($koneksi, $query_laporan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Si Pesat</title>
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
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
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

        .offcanvas .nav-link:hover,
        .offcanvas .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .main-card {
            background: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 4px 20px rgba(6, 78, 59, 0.03);
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .btn-emerald {
            background-color: var(--emerald-dark);
            color: white;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            transition: all 0.2s;
        }

        .btn-emerald:hover {
            background-color: #043629;
            color: white;
        }

        /* Badges status */
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }

        .badge-menunggu {
            background-color: #e2e8f0;
            color: #475569;
        }

        .badge-diproses {
            background-color: #fef3c7;
            color: #d97706;
        }

        .badge-ditanggapi {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .badge-selesai {
            background-color: #d1fae5;
            color: #059669;
        }

        .badge-tolak {
            background-color: #fee2e2;
            color: #dc2626;
        }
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

                    <ul class="nav flex-column mt-3">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fa-solid fa-gauge me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="validasi.php">
                                <i class="fa-solid fa-clipboard-check me-2"></i> Validasi & Respon
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cetak_laporan.php">
                                <i class="fa-solid fa-print me-2"></i> Cetak Laporan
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
                                <a class="nav-link active text-white" href="dashboard.php">
                                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white-50" href="validasi.php">
                                    <i class="fa-solid fa-clipboard-check me-2"></i> Validasi & Respon
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white-50" href="cetak_laporan.php">
                                    <i class="fa-solid fa-print me-2"></i> Cetak Laporan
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
                        <h2 class="fw-bold m-0 text-dark">Halo, <?= htmlspecialchars($nama_petugas); ?>!</h2>
                        <p class="text-muted small d-none d-sm-block m-0">Selamat datang kembali di pusat manajemen pengaduan wilayah.</p>
                    </div>
                    <button class="btn btn-emerald d-md-none px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>

                <div class="row g-3 mb-5">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="validasi.php" class="card stat-card p-3 bg-white border-start border-4 border-primary h-100 text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Masuk (Global)</p>
                                    <h3 class="fw-bold m-0 text-dark"><?= $count_total; ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                                    <i class="fa-solid fa-inbox fs-4"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="validasi.php" class="card stat-card p-3 bg-white border-start border-4 border-secondary h-100 text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Menunggu</p>
                                    <h3 class="fw-bold m-0 text-dark"><?= $count_menunggu; ?></h3>
                                </div>
                                <div class="bg-secondary bg-opacity-10 p-3 rounded-3 text-secondary">
                                    <i class="fa-solid fa-clock fs-4"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="validasi.php" class="card stat-card p-3 bg-white border-start border-4 border-warning h-100 text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Diproses</p>
                                    <h3 class="fw-bold m-0 text-dark"><?= $count_proses; ?></h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-3 rounded-3 text-warning">
                                    <i class="fa-solid fa-spinner fs-4"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="validasi.php" class="card stat-card p-3 bg-white border-start border-4 border-success h-100 text-decoration-none">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Selesai</p>
                                    <h3 class="fw-bold m-0 text-dark"><?= $count_selesai; ?></h3>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success">
                                    <i class="fa-solid fa-circle-check fs-4"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="card main-card p-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-2">
                        <div>
                            <h4 class="fw-bold text-dark mb-1">Monitoring Pengaduan Masyarakat</h4>
                            <p class="text-muted small mb-0">Daftar keluhan real-time dari seluruh masyarakat.</p>
                        </div>
                        <div>
                            <a href="validasi.php" class="btn btn-emerald shadow-sm text-white">
                                <i class="fa-solid fa-clipboard-check me-1"></i> Kelola & Beri Respon
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted small uppercase">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Pelapor</th>
                                    <th width="15%">Tanggal</th>
                                    <th width="35%">Judul Laporan</th>
                                    <th width="15%" class="text-center">Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <?php
                                if (mysqli_num_rows($tampil_laporan) > 0) :
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($tampil_laporan)) :
                                        $status_raw = strtolower($row['status_laporan']);
                                        $status_class = 'badge-menunggu'; // Default jika status '0' atau 'Menunggu'

                                        if ($status_raw == 'diproses') $status_class = 'badge-diproses';
                                        if ($status_raw == 'ditanggapi') $status_class = 'badge-ditanggapi';
                                        if ($status_raw == 'selesai') $status_class = 'badge-selesai';
                                        if ($status_raw == 'ditolak' || $status_raw == 'tolak') $status_class = 'badge-tolak';
                                ?>
                                        <tr>
                                            <td class="fw-bold text-muted"><?= $no++; ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($row['nama_warga']); ?></td>
                                            <td><?= date('d M Y', strtotime($row['tanggal_laporan'])); ?></td>
                                            <td>
                                                <div class="text-dark text-truncate" style="max-width: 280px;"><?= htmlspecialchars($row['judul_laporan']); ?></div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-status <?= $status_class; ?>">
                                                    <?= ($row['status_laporan'] == '0') ? 'Menunggu' : $row['status_laporan']; ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 px-2 py-1" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_laporan']; ?>">
                                                    <i class="fa-solid fa-magnifying-glass"></i> Cek Bukti
                                                </button>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="modalDetail<?= $row['id_laporan']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <div class="modal-header border-0 pb-0">
                                                        <span class="badge badge-status <?= $status_class; ?>"><?= ($row['status_laporan'] == '0') ? 'Menunggu' : $row['status_laporan']; ?></span>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <p class="text-muted small mb-1">Pengirim: <b><?= htmlspecialchars($row['nama_warga']); ?></b> pada <?= date('d M Y, H:i', strtotime($row['tanggal_laporan'])); ?> WIB</p>
                                                        <h4 class="fw-bold text-dark mb-3"><?= htmlspecialchars($row['judul_laporan']); ?></h4>

                                                        <div class="mb-4">
                                                            <h6 class="fw-bold text-muted small uppercase mb-1">Isi Keluhan Warga:</h6>
                                                            <p class="text-dark bg-light p-3 rounded-3 mb-0" style="white-space: pre-line; font-size: 0.92rem;"><?= htmlspecialchars($row['isi_laporan']); ?></p>
                                                        </div>

                                                        <div>
                                                            <h6 class="fw-bold text-muted small uppercase mb-2">Foto Lampiran Bukti:</h6>
                                                            <?php if ($row['foto_laporan']) : ?>
                                                                <img src="../uploads/<?= $row['foto_laporan']; ?>" class="img-fluid rounded-3 w-100 shadow-sm" style="max-height: 250px; object-fit: cover;" alt="Bukti Foto">
                                                            <?php else : ?>
                                                                <div class="bg-light text-center py-4 rounded-3 text-muted border border-dashed small"><i class="fa-solid fa-image-slash me-1"></i> Warga tidak melampirkan foto bukti.</div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    endwhile;
                                else:
                                    ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Belum ada laporan pengaduan masuk dari warga.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>