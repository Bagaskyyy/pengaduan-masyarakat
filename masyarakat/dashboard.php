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
$nama_user     = $_SESSION['nama'];

// PROSES KIRIM LAPORAN
if (isset($_POST['kirim_laporan'])) {
    $judul_laporan = mysqli_real_escape_string($koneksi, $_POST['judul_laporan']);
    $isi_laporan   = mysqli_real_escape_string($koneksi, $_POST['isi_laporan']);

    $foto          = $_FILES['foto_laporan']['name'];
    $tmp_name      = $_FILES['foto_laporan']['tmp_name'];

    if ($foto != "") {
        $ekstensi_file = pathinfo($foto, PATHINFO_EXTENSION);
        $nama_foto_baru = time() . '_' . rand(100, 999) . '.' . $ekstensi_file;

        $path_upload    = "../uploads/" . $nama_foto_baru;
        move_uploaded_file($tmp_name, $path_upload);
    } else {
        $nama_foto_baru = NULL;
    }

    $query = "INSERT INTO laporan (id_masyarakat, id_petugas, judul_laporan, isi_laporan, foto_laporan, status_laporan) 
              VALUES ('$id_masyarakat', NULL, '$judul_laporan', '$isi_laporan', '$nama_foto_baru', 'Menunggu')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Laporan berhasil dikirim dan berstatus Menunggu!'); window.location='dashboard.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// REVISI STATISTIK: Menyesuaikan status logika untuk dashboard masyarakat
$count_total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE id_masyarakat='$id_masyarakat'"))['total'];
$count_proses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE id_masyarakat='$id_masyarakat' AND (status_laporan='Menunggu' OR status_laporan='Diproses')"))['total']; // Menghitung antrean aktif warga
$count_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE id_masyarakat='$id_masyarakat' AND status_laporan='selesai'"))['total'];
$count_ditolak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE id_masyarakat='$id_masyarakat' AND status_laporan='ditolak'"))['total'];

// REVISI QUERY: Ditambahkan LEFT JOIN ke tabel tanggapan dan petugas untuk menarik feedback
$query_tampil = "SELECT laporan.*, tanggapan.isi_tanggapan, tanggapan.tanggal_tanggapan, petugas.nama_petugas 
                 FROM laporan 
                 LEFT JOIN tanggapan ON laporan.id_laporan = tanggapan.id_laporan 
                 LEFT JOIN petugas ON tanggapan.id_petugas = petugas.id_petugas 
                 WHERE laporan.id_masyarakat='$id_masyarakat' 
                 ORDER BY laporan.id_laporan DESC";
$tampil_laporan = mysqli_query($koneksi, $query_tampil);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - Si Pesat</title>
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

        /* Logout Button Sidebar */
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

        /* KUSTOMISASI OFF_CANVAS (SIDEBAR HP) */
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

                    <ul class="nav flex-column mt-4">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fa-solid fa-gauge me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profil.php">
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
                                <a class="nav-link active text-white" href="dashboard.php">
                                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white-50" href="profil.php">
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
                        <h2 class="fw-bold m-0 text-dark">Halo, <?= htmlspecialchars($nama_user); ?>!</h2>
                        <p class="text-muted small d-none d-sm-block m-0">Selamat datang di panel pengaduan masyarakat.</p>
                    </div>
                    <button class="btn btn-emerald d-md-none px-3 ms-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-3">
                        <div class="card stat-card p-3 bg-white border-start border-4 border-success h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Total Laporan</p>
                                    <h3 class="fw-bold m-0"><?= $count_total; ?></h3>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success">
                                    <i class="fa-solid fa-folder-open fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="card stat-card p-3 bg-white border-start border-4 border-warning h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Menunggu Validasi</p>
                                    <h3 class="fw-bold m-0"><?= $count_proses; ?></h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-3 rounded-3 text-warning">
                                    <i class="fa-solid fa-clock fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="card stat-card p-3 bg-white border-start border-4 border-primary h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Laporan Selesai</p>
                                    <h3 class="fw-bold m-0"><?= $count_selesai; ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                                    <i class="fa-solid fa-circle-check fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="card stat-card p-3 bg-white border-start border-4 border-danger h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1 fw-medium">Laporan Ditolak</p>
                                    <h3 class="fw-bold m-0"><?= $count_ditolak; ?></h3>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-3 rounded-3 text-danger">
                                    <i class="fa-solid fa-circle-xmark fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-lg-5">
                        <div class="card main-card p-4">
                            <h4 class="fw-bold text-dark mb-1">Buat Laporan Baru</h4>
                            <p class="text-muted small mb-4">Laporkan keluhan atau aspirasi Anda secara valid.</p>

                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Judul Pengaduan</label>
                                    <input type="text" name="judul_laporan" class="form-control form-control-custom" placeholder="Contoh: Jalan Rusak di RT 03" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Isi Keluhan & Detail</label>
                                    <textarea name="isi_laporan" class="form-control form-control-custom" rows="4" placeholder="Tuliskan kronologi dan detail lokasi kejadian secara jelas..." required></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-semibold text-muted">Unggah Foto Bukti</label>
                                    <input type="file" name="foto_laporan" class="form-control form-control-custom" accept="image/*">
                                </div>

                                <button type="submit" name="kirim_laporan" class="btn btn-emerald w-100 shadow-sm">
                                    <i class="fa-solid fa-paper-plane me-1"></i> KIRIM PENGADUAN
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-12 col-lg-7">
                        <div class="card main-card p-4">
                            <h4 class="fw-bold text-dark mb-1">Riwayat Pengaduan Anda</h4>
                            <p class="text-muted small mb-4">Daftar keluhan yang pernah Anda ajukan ke sistem.</p>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light text-muted small uppercase">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="25%">Tanggal & Judul</th>
                                            <th width="40%">Isi Laporan</th>
                                            <th width="10%" class="text-center">Status</th>
                                            <th width="20%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        <?php
                                        if (mysqli_num_rows($tampil_laporan) > 0) :
                                            $no = 1;
                                            while ($row = mysqli_fetch_assoc($tampil_laporan)) :
                                                // REVISI: Mengatur pengecekan status string agar support database lowercase baru ('ditolak')
                                                $status_raw = strtolower($row['status_laporan']);
                                                $status_class = 'badge-menunggu';
                                                $status_text = $row['status_laporan']; // Default teks asli bawaan database

                                                if ($status_raw == 'diproses') {
                                                    $status_class = 'badge-diproses';
                                                } elseif ($status_raw == 'selesai') {
                                                    $status_class = 'badge-selesai';
                                                } elseif ($status_raw == 'tolak' || $status_raw == 'ditolak') {
                                                    $status_class = 'badge-tolak';
                                                    $status_text = 'Ditolak'; // Menampilkan teks kapital awal yang formal untuk masyarakat
                                                }
                                        ?>
                                                <tr>
                                                    <td class="fw-bold text-muted"><?= $no++; ?></td>
                                                    <td>
                                                        <div class="fw-bold text-dark text-truncate" style="max-width: 160px;"><?= htmlspecialchars($row['judul_laporan']); ?></div>
                                                        <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?= date('d M Y', strtotime($row['tanggal_laporan'])); ?></small>
                                                    </td>
                                                    <td>
                                                        <p class="text-muted m-0 text-truncate" style="max-width: 200px;"><?= htmlspecialchars($row['isi_laporan']); ?></p>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-status <?= $status_class; ?>">
                                                            <?= $status_text; ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-4 px-2" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_laporan']; ?>">
                                                            <i class="fa-solid fa-eye"></i> Detail
                                                        </button>
                                                    </td>
                                                </tr>

                                                <div class="modal fade" id="modalDetail<?= $row['id_laporan']; ?>" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                                        <div class="modal-content rounded-4 border-0 shadow">
                                                            <div class="modal-header border-0 pb-0">
                                                                <span class="badge badge-status <?= $status_class; ?>"><?= $status_text; ?></span>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body p-4">
                                                                <div class="row g-3">
                                                                    <div class="col-12 col-md-6 border-end">
                                                                        <p class="text-muted small mb-1">Diajukan pada: <?= date('d M Y, H:i', strtotime($row['tanggal_laporan'])); ?> WIB</p>
                                                                        <h4 class="fw-bold text-dark mb-3"><?= htmlspecialchars($row['judul_laporan']); ?></h4>

                                                                        <div class="mb-3">
                                                                            <h6 class="fw-bold text-muted small uppercase mb-1">Isi Laporan Keluhan:</h6>
                                                                            <p class="text-dark bg-light p-3 rounded-3 mb-0" style="white-space: pre-line; font-size: 0.92rem; max-height: 120px; overflow-y: auto;"><?= htmlspecialchars($row['isi_laporan']); ?></p>
                                                                        </div>

                                                                        <div>
                                                                            <h6 class="fw-bold text-muted small uppercase mb-2">Foto Lampiran Bukti:</h6>
                                                                            <?php if ($row['foto_laporan']) : ?>
                                                                                <img src="../uploads/<?= $row['foto_laporan']; ?>" class="img-fluid rounded-3 w-100 shadow-sm" style="max-height: 150px; object-fit: cover;" alt="Bukti Foto">
                                                                            <?php else : ?>
                                                                                <div class="bg-light text-center py-4 rounded-3 text-muted border border-dashed small"><i class="fa-solid fa-image-slash me-1"></i> Tidak melampirkan foto bukti.</div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 col-md-6 ps-md-3">
                                                                        <h6 class="fw-bold text-dark mb-2">Respon Resmi Petugas:</h6>
                                                                        <?php if (!empty($row['isi_tanggapan'])) : ?>
                                                                            <div class="p-3 rounded-3 bg-success bg-opacity-10 border-start border-4 border-success mb-2">
                                                                                <p class="text-dark small mb-2" style="white-space: pre-line;"><?= htmlspecialchars($row['isi_tanggapan']); ?></p>
                                                                                <span class="text-muted d-block" style="font-size: 0.72rem;">
                                                                                    <i class="fa-solid fa-user-shield me-1"></i> Petugas: <b><?= htmlspecialchars($row['nama_petugas']); ?></b><br>
                                                                                    <i class="fa-regular fa-calendar-check me-1"></i> Tanggal: <?= date('d M Y, H:i', strtotime($row['tanggal_tanggapan'])); ?> WIB
                                                                                </span>
                                                                            </div>
                                                                        <?php else : ?>
                                                                            <div class="text-center py-4 bg-light rounded-3 text-muted">
                                                                                <i class="fa-solid fa-spinner text-secondary mb-2 fs-4"></i>
                                                                                <p class="m-0 small fw-semibold">Belum Ada Tanggapan</p>
                                                                                <span class="text-muted d-block" style="font-size: 0.75rem;">Laporan Anda sedang masuk antrean tim validasi petugas.</span>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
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
                                                <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat pengaduan.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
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