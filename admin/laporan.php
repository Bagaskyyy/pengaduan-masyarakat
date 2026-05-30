<?php
session_start();
// Mundur 1 folder untuk mengambil file koneksi
include '../config/koneksi.php';
global $koneksi;

// Proteksi halaman: Pastikan yang masuk adalah admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// AMBIL SEMUA DATA LAPORAN (Menyesuaikan relasi id_masyarakat)
$query_laporan = "SELECT laporan.*, masyarakat.nik, masyarakat.nama AS nama_warga, masyarakat.alamat 
                  FROM laporan 
                  LEFT JOIN masyarakat ON laporan.id_masyarakat = masyarakat.id_masyarakat 
                  ORDER BY laporan.id_laporan DESC";
$tampil_laporan = mysqli_query($koneksi, $query_laporan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cetak Laporan - Si Pesat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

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

        .sidebar .nav-link:hover,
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
            max-width: 100%;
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

        .btn-emerald:hover {
            background-color: #043629;
            color: white;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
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

        .tabel-scroll-kustom {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            margin-top: 15px;
            margin-bottom: 15px;
        }

        #tabelCetak {
            width: 100% !important;
            margin: 0 auto;
        }

        #tabelCetak th,
        #tabelCetak td {
            text-align: center !important;
            vertical-align: middle !important;
            white-space: nowrap;
            padding: 14px 18px;
        }

        /* Styling Button Print */
        .dt-buttons .btn-secondary {
            background-color: #064e3b !important;
            border-color: #064e3b !important;
            color: white !important;
            font-weight: 600;
            border-radius: 10px !important;
            padding: 8px 20px;
            margin-bottom: 10px;
            transition: all 0.2s;
        }

        .dt-buttons .btn-secondary:hover {
            background-color: #043629 !important;
            border-color: #043629 !important;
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
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dt-buttons {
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
                        <li class="nav-item"><a class="nav-link" href="user.php"><i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
                        <li class="nav-item"><a class="nav-link active" href="laporan.php"><i class="fa-solid fa-file-lines me-2"></i> Data Laporan</a></li>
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
                        <li class="nav-item"><a class="nav-link" href="user.php"><i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
                        <li class="nav-item"><a class="nav-link" href="laporan.php"><i class="fa-solid fa-file-lines me-2"></i> Data Laporan</a></li>
                    </ul>
                    <a href="../logout.php" class="btn-sidebar-logout text-center mt-4" onclick="return confirm('Apakah Anda yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
                </div>
            </div>

            <div class="col-12 col-md-9 col-lg-10 ms-auto p-3 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold m-0 text-dark">Cetak Laporan</h2>
                        <p class="text-muted small m-0 d-none d-sm-block">Gunakan filter pencarian di bawah untuk memilah data sebelum mencetak dokumen resmi.</p>
                    </div>
                    <button class="btn btn-emerald d-md-none px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"><i class="fa-solid fa-bars"></i></button>
                </div>

                <div class="card main-card p-3 p-md-4">

                    <table id="tabelCetak" class="table table-hover align-middle mb-0" style="width: 100%;">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th>No</th>

                                <th>Tanggal Masuk</th>
                                <th>NIK</th>
                                <th>Nama Pelapor</th>
                                <th>Alamat</th>
                                <th>Judul Laporan</th>
                                <th>Isi Pengaduan</th>
                                <th>Status Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($tampil_laporan) > 0) :
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($tampil_laporan)) :
                                    $status_check = strtolower($row['status_laporan']);
                                    $status_class = 'badge-menunggu';
                                    if ($status_check == 'diproses') $status_class = 'badge-diproses';
                                    if ($status_check == 'selesai') $status_class = 'badge-selesai';
                                    if ($status_check == 'tolak' || $status_check == 'ditolak') $status_class = 'badge-tolak';
                            ?>
                                    <tr>
                                        <td class="text-muted small"><?= $no++; ?></td>
                                        <td><small class="text-muted"><?= date('d-m-Y', strtotime($row['tanggal_laporan'])); ?></small></td>
                                        <td><span class="text-secondary small"><?= !empty($row['nik']) ? htmlspecialchars($row['nik']) : '-'; ?></span></td>

                                        <td class="fw-semibold"><?= !empty($row['nama_warga']) ? htmlspecialchars($row['nama_warga']) : 'Warga / Anonim'; ?></td>

                                        <td><span class="text-secondary small"><?= !empty($row['alamat']) ? htmlspecialchars($row['alamat']) : '-'; ?></span></td>
                                        <td class="fw-medium text-dark"><?= htmlspecialchars($row['judul_laporan']); ?></td>
                                        <td>
                                            <div class="text-truncate text-start" style="max-width: 200px;"><?= htmlspecialchars($row['isi_laporan']); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge badge-status <?= $status_class; ?>">
                                                <?= ($row['status_laporan'] == '0') ? 'Menunggu' : $row['status_laporan']; ?>
                                            </span>
                                        </td>
                                    </tr>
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

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script>
        // PAGINATION LIMITER
        $.extend($.fn.dataTable.ext.pager, {
            simple_numbers_no_ellipses: function(page, pages) {
                var numbers = [];
                var buttons = 2;
                var half = Math.floor(buttons / 2);
                var start = Math.max(0, page - half);
                var end = Math.min(pages, start + buttons);
                if (end - start < buttons) {
                    start = Math.max(0, end - buttons);
                }
                for (var i = start; i < end; i++) {
                    numbers.push(i);
                }
                return ['first', 'previous', numbers, 'next', 'last'];
            }
        });

        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#tabelCetak')) {
                $('#tabelCetak').DataTable({
                    "retrieve": true,
                    "pagingType": "simple_numbers_no_ellipses",

                    // STYLING LAYOUT: Baris 1 khusus Button (B), Baris 2 khusus Length (l) dan Filter (f) sejajar
                    "dom": "<'row'<'col-12 mb-3'B>>" +
                        "<'row'<'col-12 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mb-2'lf>>" +
                        "<'row'<'col-12'<'tabel-scroll-kustom't>>>" +
                        "<'row'<'col-12'i><'col-12'p>>",

                    "buttons": [{
                        extend: 'print',
                        text: '<i class="fa-solid fa-print me-2"></i> Cetak Laporan',
                        className: 'btn btn-secondary shadow-sm',
                        title: '',
                        exportOptions: {
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        customize: function(win) {
                            $(win.document.body).prepend(
                                '<div style="text-align:center; margin-bottom:30px;">' +
                                '   <h2 style="font-weight:700; margin-bottom:5px; color:#111;">LAPORAN PENGADUAN MASYARAKAT</h2>' +
                                '   <h4 style="font-weight:500; color:#555; margin-top:0;">Aplikasi Sistem Informasi Pengaduan Masyarakat (Si Pesat)</h4>' +
                                '   <hr style="border:1px solid #333; width:100%; margin-top:15px;">' +
                                '</div>'
                            );

                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css({
                                    'width': '100%',
                                    'border-collapse': 'collapse',
                                    'font-family': '"Plus Jakarta Sans", sans-serif',
                                    'font-size': '11px'
                                });

                            $(win.document.body).find('table th, table td').css({
                                'border': '1px solid #ddd',
                                'padding': '8px',
                                'text-align': 'center'
                            });

                            $(win.document.body).find('table th').css({
                                'background-color': '#f8f9fa',
                                'font-weight': '700'
                            });
                        }
                    }],
                    "language": {
                        "search": "Cari :",
                        "searchPlaceholder": "Ketik kata kunci...",
                        "lengthMenu": "Tampilkan _MENU_ data",
                        "zeroRecords": "Maaf, data laporan tidak ditemukan",
                        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ laporan",
                        "infoEmpty": "Tidak ada data tersedia",
                        "paginate": {
                            "first": "<i class='fa-solid fa-angles-left text-success'></i>",
                            "previous": "<i class='fa-solid fa-chevron-left text-success'></i>",
                            "next": "<i class='fa-solid fa-chevron-right text-success'></i>",
                            "last": "<i class='fa-solid fa-angles-right text-success'></i>"
                        }
                    },
                    "ordering": false,
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100]
                });
            }
        });
    </script>
</body>

</html>