<?php
session_start();

date_default_timezone_set('Asia/Jakarta');

include '../config/koneksi.php';
global $koneksi;

mysqli_query($koneksi, "SET time_zone = '+07:00'");

// Proteksi halaman: Pastikan yang masuk adalah petugas atau admin
if (!isset($_SESSION['login']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit;
}

// Menyesuaikan session ID petugas
$id_petugas = isset($_SESSION['id_petugas']) ? $_SESSION['id_petugas'] : ($_SESSION['id_user'] ?? 1);

// PROSES INPUT TANGGAPAN DAN UPDATE STATUS LAPORAN
if (isset($_POST['kirim_tanggapan'])) {
    $id_laporan       = $_POST['id_laporan'];
    $status_laporan   = $_POST['status_laporan']; 
    $isi_tanggapan    = mysqli_real_escape_string($koneksi, $_POST['isi_tanggapan']);
    
    // Sekarang variabel ini akan bernilai waktu WIB yang akurat
    $tanggal_tanggapan = date('Y-m-d H:i:s');

    // Cek status duplikasi tanggapan
    $cek_tanggapan = mysqli_query($koneksi, "SELECT * FROM tanggapan WHERE id_laporan = '$id_laporan'");
    
    if (mysqli_num_rows($cek_tanggapan) > 0) {
        $query_tanggapan = "UPDATE tanggapan SET 
                            id_petugas = '$id_petugas', 
                            isi_tanggapan = '$isi_tanggapan', 
                            tanggal_tanggapan = '$tanggal_tanggapan', 
                            status_tanggapan = '$status_laporan' 
                            WHERE id_laporan = '$id_laporan'";
    } else {
        $query_tanggapan = "INSERT INTO tanggapan (id_laporan, id_petugas, isi_tanggapan, tanggal_tanggapan, status_tanggapan) 
                            VALUES ('$id_laporan', '$id_petugas', '$isi_tanggapan', '$tanggal_tanggapan', '$status_laporan')";
    }

    if (mysqli_query($koneksi, $query_tanggapan)) {
        $query_status = "UPDATE laporan SET status_laporan = '$status_laporan', id_petugas = '$id_petugas' WHERE id_laporan = '$id_laporan'";
        mysqli_query($koneksi, $query_status);
        
        echo "<script>alert('Status laporan berhasil diperbarui!'); window.location='validasi.php';</script>";
    } else {
        echo "Gagal memproses validasi: " . mysqli_error($koneksi);
    }
}

// AMBIL SEMUA PENGADUAN
$query_laporan = "SELECT laporan.*, masyarakat.nama AS nama_warga, tanggapan.isi_tanggapan 
                  FROM laporan 
                  LEFT JOIN masyarakat ON laporan.id_masyarakat = masyarakat.id_masyarakat 
                  LEFT JOIN tanggapan ON laporan.id_laporan = tanggapan.id_laporan
                  ORDER BY laporan.id_laporan DESC";
$tampil_laporan = mysqli_query($koneksi, $query_laporan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Validasi & Respon - Si Pesat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    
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
            overflow-x: hidden;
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
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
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
            max-width: 100%;
        }

        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px;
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
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            transition: all 0.2s;
        }
        .btn-emerald:hover { background-color: #043629; color: white; }
        
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-menunggu { background-color: #e2e8f0; color: #475569; }
        .badge-diproses { background-color: #fef3c7; color: #d97706; }
        .badge-selesai { background-color: #d1fae5; color: #059669; }
        .badge-tolak { background-color: #fee2e2; color: #dc2626; }

        /* ==================== UPDATE KELAS FIX STAY KUSTOM ==================== */
        .tabel-scroll-kustom {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-top: 15px;
            margin-bottom: 15px;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
        }

        #tabelValidasi {
            width: 100% !important;
            margin: 0 auto;
        }

        #tabelValidasi th,
        #tabelValidasi td {
            text-align: center !important;
            vertical-align: middle !important;
            white-space: nowrap;
            padding: 14px 18px;
        }

        table.dataTable thead .sorting:after,
        table.dataTable thead .sorting:before,
        table.dataTable thead .sorting_asc:after,
        table.dataTable thead .sorting_asc:before,
        table.dataTable thead .sorting_desc:after,
        table.dataTable thead .sorting_desc:before {
            display: none !important;
        }
        table.dataTable thead th {
            background-image: none !important;
            cursor: default !important;
        }

        .dataTables_filter input {
            border: 1px solid #e2e8f0 !important;
            padding: 6px 12px !important;
            border-radius: 10px !important;
            outline: none !important;
            margin-bottom: 10px;
        }
        .dataTables_filter input:focus {
            border-color: var(--emerald-dark) !important;
            box-shadow: none !important;
        }

        .page-item.active .page-link {
            background-color: var(--emerald-dark) !important;
            border-color: var(--emerald-dark) !important;
            color: white !important;
        }
        .page-link {
            color: var(--emerald-light) !important;
        }

        @media (max-width: 767.98px) {
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                text-align: center !important;
                float: none !important;
                width: 100% !important;
                margin-bottom: 12px;
                display: flex;
                flex-direction: column;
                align-items: center; 
                justify-content: center;
            }
            
            .dataTables_wrapper .dataTables_filter input {
                width: 90% !important; 
                margin-left: 0 !important;
                margin-top: 6px;
                display: inline-block;
            }

            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: center !important;
                float: none !important;
                width: 100% !important;
                margin-top: 10px;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            
            .dataTables_wrapper .dataTables_paginate .pagination {
                justify-content: center !important;
            }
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
                    <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="validasi.php"><i class="fa-solid fa-clipboard-check me-2"></i> Validasi & Respon</a></li>
                    <li class="nav-item"><a class="nav-link" href="cetak_laporan.php"><i class="fa-solid fa-print me-2"></i> Cetak Laporan</a></li>
                </ul>
            </div>
            <div>
                <hr class="text-white-50">
                <a href="../logout.php" class="btn-sidebar-logout text-center" onclick="return confirm('Apakah Anda yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
            </div>
        </div>

        <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
            <div class="offcanvas-header p-4">
                <h5 class="offcanvas-title fw-bold text-white">Si Pesat <i class="fa-solid fa-bullhorn ms-2"></i></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body p-4 d-flex flex-column justify-content-between">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="validasi.php"><i class="fa-solid fa-clipboard-check me-2"></i> Validasi & Respon</a></li>
                    <li class="nav-item"><a class="nav-link" href="cetak_laporan.php"><i class="fa-solid fa-print me-2"></i> Cetak Laporan</a></li>
                </ul>
                <a href="../logout.php" class="btn-sidebar-logout text-center mt-4" onclick="return confirm('Apakah Anda yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
            </div>
        </div>

        <div class="col-12 col-md-9 col-lg-10 ms-auto p-3 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold m-0 text-dark">Validasi & Respon</h2>
                    <p class="text-muted small m-0 d-none d-sm-block">Tinjau laporan masuk, perbarui perkembangan, dan kirim tanggapan resmi.</p>
                </div>
                <button class="btn btn-emerald d-md-none px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"><i class="fa-solid fa-bars"></i></button>
            </div>

            <div class="card main-card p-3 p-md-4">
                
                <table id="tabelValidasi" class="table table-hover align-middle mb-0" style="width: 100%;">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th>No</th>
                            <th>Pelapor</th>
                            <th>Judul Laporan</th>
                            <th>Status Sistem</th>
                            <th>Aksi Operasional</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($tampil_laporan) > 0) :
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($tampil_laporan)) : 
                                $status_check = strtolower($row['status_laporan']);
                                $status_class = 'badge-menunggu';
                                if($status_check == 'diproses') $status_class = 'badge-diproses';
                                if($status_check == 'selesai') $status_class = 'badge-selesai';
                                if($status_check == 'tolak' || $status_check == 'ditolak') $status_class = 'badge-tolak';
                        ?>
                            <tr>
                                <td class="text-muted small"><?= $no++; ?></td>
                                <td class="fw-semibold"><?= !empty($row['nama_warga']) ? htmlspecialchars($row['nama_warga']) : 'Warga / Anonim'; ?></td>
                                <td>
                                    <div class="text-dark fw-medium text-truncate" style="max-width: 200px; margin: 0 auto;"><?= htmlspecialchars($row['judul_laporan']); ?></div>
                                    <small class="text-muted"><i class="fa-regular fa-calendar-days me-1"></i><?= date('d M Y', strtotime($row['tanggal_laporan'])); ?></small>
                                </td>
                                <td>
                                    <span class="badge badge-status <?= $status_class; ?>">
                                        <?= ($row['status_laporan'] == '0') ? 'Menunggu' : $row['status_laporan']; ?>
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-emerald px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalRespon<?= $row['id_laporan']; ?>">
                                        <i class="fa-solid fa-comment-medical"></i><span class="ms-1">Tanggapi</span>
                                    </button>

                                    <a href="hapus_laporan.php?id=<?= $row['id_laporan']; ?>"
                                        class="btn btn-sm btn-danger px-3 py-2 ms-1 rounded-3 text-white"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">
                                        <i class="fa-solid fa-trash-can"></i><span class="ms-1"></span>
                                    </a>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalRespon<?= $row['id_laporan']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content rounded-4 border-0 shadow-lg">
                                        <div class="modal-header border-0 bg-light p-4">
                                            <h5 class="modal-title fw-bold text-dark">Form Manajemen Status & Tanggapan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="" method="POST">
                                            <input type="hidden" name="id_laporan" value="<?= $row['id_laporan']; ?>">
                                            <div class="modal-body p-4 row g-3 text-start text-wrap"> 
                                                <div class="col-12 col-md-6 border-end">
                                                    <span class="badge badge-status <?= $status_class; ?> mb-2">Status Saat Ini: <?= ($row['status_laporan'] == '0') ? 'Menunggu' : $row['status_laporan']; ?></span>
                                                    <p class="text-muted small mb-3">Oleh: <b><?= !empty($row['nama_warga']) ? htmlspecialchars($row['nama_warga']) : 'Warga / Anonim'; ?></b></p>
                                                    <h5 class="fw-bold text-dark mb-2" style="white-space: normal;"><?= htmlspecialchars($row['judul_laporan']); ?></h5>
                                                    <p class="text-muted bg-light p-3 rounded-3" style="max-height: 150px; overflow-y: auto; white-space: pre-line; font-size: 0.88rem;"><?= htmlspecialchars($row['isi_laporan']); ?></p>
                                                    <div class="mt-2">
                                                        <?php if (isset($row['foto_laporan']) && $row['foto_laporan']) : ?>
                                                            <label class="form-label small fw-semibold text-muted">Lampiran Bukti:</label>
                                                            <img src="../uploads/<?= $row['foto_laporan']; ?>" class="img-fluid rounded-3 w-100 shadow-sm" style="max-height: 140px; object-fit: cover;" alt="Bukti">
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 ps-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold text-dark">Ubah Status Laporan Ke:</label>
                                                        <select name="status_laporan" class="form-select form-control-custom" required>
                                                            <option value="0" <?= $row['status_laporan'] == '0' ? 'selected' : ''; ?>>Menunggu (Baru Masuk)</option>
                                                            <option value="diproses" <?= $status_check == 'diproses' ? 'selected' : ''; ?>>Diproses (Mulai Ditangani)</option>
                                                            <option value="selesai" <?= $status_check == 'selesai' ? 'selected' : ''; ?>>Selesai (Tuntas Dikerjakan)</option>
                                                            <option value="ditolak" <?= ($status_check == 'tolak' || $status_check == 'ditolak') ? 'selected' : ''; ?>>Ditolak (Laporan Palsu / Hoax)</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label small fw-semibold text-dark">Isi Tanggapan Petugas</label>
                                                        <textarea name="isi_tanggapan" class="form-control form-control-custom" rows="5" placeholder="Tulis tanggapan atau alasan di sini..." required><?= htmlspecialchars($row['isi_tanggapan'] ?? ''); ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                                                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="kirim_tanggapan" class="btn btn-emerald px-4 shadow-sm"><i class="fa-solid fa-paper-plane me-1"></i> Perbarui & Kirim</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endwhile; 
                        endif; 
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    // LOGIKA PAGINATION KUSTOM (MENGUNCI MAKSIMAL 2 ANGKA NAVIGASI)
    $.extend($.fn.dataTable.ext.pager, {
        simple_numbers_no_ellipses: function (page, pages) {
            var numbers = [];
            var buttons = 2; 
            var half = Math.floor(buttons / 2);
            var start = Math.max(0, page - half);
            var end = Math.min(pages, start + buttons);
            if (end - start < buttons) { start = Math.max(0, end - buttons); }
            for (var i = start; i < end; i++) { numbers.push(i); }
            return ['first', 'previous', numbers, 'next', 'last'];
        }
    });

    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#tabelValidasi')) {
            $('#tabelValidasi').DataTable({
                "retrieve": true,
                "pagingType": "simple_numbers_no_ellipses", 
                
                // FIX: Menambahkan 'l' di depan 'f' agar dropdown jumlah data muncul kembali
                "dom": "<'row'<'col-12 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2'lf>>" +
                       "<'row'<'col-12'<'tabel-scroll-kustom't>>>" + 
                       "<'row'<'col-12'i><'col-12'p>>",

                "language": {
                    "search": "Cari : ",
                    "searchPlaceholder": "Ketik kata kunci...",
                    "lengthMenu": "Tampilkan _MENU_ data", // Teks dropdown boks entries
                    "zeroRecords": "Maaf, data laporan tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ laporan",
                    "infoEmpty": "Tidak ada data tersedia",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "paginate": {
                        "first": "<i class='fa-solid fa-angles-left text-success'></i>",
                        "previous": "<i class='fa-solid fa-chevron-left text-success'></i>",
                        "next": "<i class='fa-solid fa-chevron-right text-success'></i>",
                        "last": "<i class='fa-solid fa-angles-right text-success'></i>"
                    }
                },
                "ordering": false, 
                "columnDefs": [{
                        "className": "text-center",
                        "targets": "_all"
                    }
                ],
                "pageLength": 10, // Default awal menampilkan 10 data
                "lengthMenu": [10, 25, 50, 100] // Opsi pilihan batas halaman
            });
        }
    });
</script>
</body>
</html>