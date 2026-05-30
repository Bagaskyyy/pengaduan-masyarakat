<?php
session_start();
// Mundur 1 folder untuk mengambil file koneksi jika dibutuhkan di masa depan
include '../config/koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../login.php");
    exit;
}

$nama_user = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alur & Panduan Pengaduan - Si Pesat</title>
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
        
        /* Logout Button Sidebar (Sesuai Revisi Manualmu) */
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
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        /* Content Styling */
        .main-card {
            background: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 4px 20px rgba(6, 78, 59, 0.03);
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

        /* Timeline Flow Desain */
        .step-card {
            border: none;
            background-color: #f8fafc;
            border-radius: 15px;
            transition: transform 0.2s;
        }
        .step-card:hover {
            transform: translateY(-3px);
            background-color: #ffffff;
            box-shadow: 0 10px 25px rgba(6, 78, 59, 0.05);
        }
        .step-number {
            width: 45px;
            height: 45px;
            background-color: var(--emerald-dark);
            color: white;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 10px rgba(6, 78, 59, 0.2);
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fa-solid fa-gauge me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profil.php">
                            <i class="fa-solid fa-user-gear me-2"></i> Profil Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="panduan.php">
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
                            <a class="nav-link text-white-50" href="profil.php">
                                <i class="fa-solid fa-user-gear me-2"></i> Profil Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-white" href="panduan.php">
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
                    <h2 class="fw-bold m-0 text-dark">Alur & Panduan Pengaduan</h2>
                    <p class="text-muted d-none d-sm-block small m-0">Pahami tahapan pengaduan agar keluhan Anda dapat diproses dengan cepat.</p>
                </div>
                <button class="btn btn-emerald d-md-none px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>

            <div class="card main-card p-4 p-md-5">
                <div class="row align-items-center mb-5">
                    <div class="col-12 col-md-8">
                        <h4 class="fw-bold text-dark mb-2">Bagaimana Sistem Berjalan?</h4>
                        <p class="text-muted mb-0">Setiap laporan pengaduan yang Anda kirimkan melewati beberapa tahapan pengecekan otomatis oleh petugas internal demi memastikan validitas data sebelum ditindaklanjuti.</p>
                    </div>
                    <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="dashboard.php" class="btn btn-emerald shadow-sm">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Mulai Melapor
                        </a>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 step-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="step-number">1</div>
                                <i class="fa-solid fa-pen-clip fs-3 text-success opacity-50"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Tulis Laporan</h5>
                            <p class="text-muted small mb-0">Isi form pengaduan di halaman dashboard dengan judul yang jelas, rincian kronologi, serta unggah lampiran foto sebagai bukti pendukung yang valid.</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 step-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="step-number">2</div>
                                <i class="fa-solid fa-spinner fs-3 text-success opacity-50"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Status: Diproses</h5>
                            <p class="text-muted small mb-0">Laporan yang sukses terkirim akan otomatis berstatus diproses. Di tahap ini, laporan sedang antre menunggu verifikasi petugas.</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 step-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="step-number">3</div>
                                <i class="fa-solid fa-comments fs-3 text-success opacity-50"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Status: Ditanggapi</h5>
                            <p class="text-muted small mb-0">Petugas telah meninjau pengaduan Anda dan memberikan respon balasan/tanggapan tertulis yang dapat Anda lihat pada detail riwayat pengaduan.</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 step-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="step-number">4</div>
                                <i class="fa-solid fa-circle-check fs-3 text-success opacity-50"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Status: Selesai</h5>
                            <p class="text-muted small mb-0">Aspirasi atau masalah yang dilaporkan telah selesai ditangani sepenuhnya di lapangan oleh pihak berwenang, dan laporan resmi diarsipkan.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 bg-light p-4 rounded-4 border-start border-4 border-success">
                    <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-triangle-exclamation text-success me-2"></i>Catatan Penting untuk Pelapor:</h6>
                    <ul class="text-muted small mb-0 ps-3">
                        <li class="mb-1">Pastikan foto bukti berformat gambar asli (.jpg, .jpeg, .png) dan bukan merupakan hasil manipulasi rekayasa digital.</li>
                        <li class="mb-1">Laporan yang mengandung unsur ujaran kebencian, informasi palsu (hoaks), atau SARA akan langsung diberi status ditolak oleh admin.</li>
                        <li>Riwayat keluhan Anda sepenuhnya dijamin aman dan hanya bisa diakses oleh Anda serta petugas sistem yang berwenang.</li>
                    </ul>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>