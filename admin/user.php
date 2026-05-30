<?php
session_start();
include '../config/koneksi.php';
global $koneksi;

// Proteksi Halaman: Hanya boleh diakses jika sudah login sebagai Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Inisialisasi array kosong untuk menampung data internal
$data_internal = [];

// 1. Ambil data Admin TERLEBIH DAHULU agar posisinya di atas
$query_admin = mysqli_query($koneksi, "SELECT id_admin AS id, nama_admin AS nama, username, no_hp, email, 'admin' AS role FROM admin ORDER BY id_admin DESC");
while ($row = mysqli_fetch_assoc($query_admin)) {
    $data_internal[] = $row;
}

// 2. Ambil data Petugas dan masukkan di bawah data Admin
$query_petugas = mysqli_query($koneksi, "SELECT id_petugas AS id, nama_petugas AS nama, username, no_hp, email, 'petugas' AS role FROM petugas ORDER BY id_petugas DESC");
while ($row = mysqli_fetch_assoc($query_petugas)) {
    $data_internal[] = $row;
}

// Ambil data Masyarakat (tetap tidak diubah)
$query_masyarakat = mysqli_query($koneksi, "SELECT * FROM masyarakat ORDER BY nik DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manajemen User - Si Pesat</title>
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

        /* CARD UTAMA & TABS */
        .main-card {
            background: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 4px 20px rgba(6, 78, 59, 0.03);
            max-width: 100%;
        }

        .nav-tabs {
            border-bottom: 2px solid #e5e7eb;
            flex-wrap: nowrap !important;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        .nav-tabs::-webkit-scrollbar {
            display: none;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #6b7280;
            font-weight: 600;
            padding: 12px 20px;
            border-bottom: 3px solid transparent;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #059669;
        }

        .nav-tabs .nav-link.active {
            color: #064e3b;
            background: transparent;
            border-bottom: 3px solid #059669;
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

        /* STYLE TABEL & SCROLLING KUSTOM (Sama seperti Laporan) */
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

        .table-custom-user th,
        .table-custom-user td {
            text-align: center !important;
            vertical-align: middle !important;
            white-space: nowrap;
            padding: 14px 18px;
            font-size: 0.9rem !important;
        }

        /* Hilangkan indikator bawaan datatables */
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

        /* Style kolom pencarian filter */
        .dataTables_filter input {
            border: 1px solid #e2e8f0 !important;
            padding: 6px 12px !important;
            border-radius: 10px !important;
            outline: none !important;
        }

        .dataTables_filter input:focus {
            border-color: var(--emerald-dark) !important;
            box-shadow: none !important;
        }

        /* Style pagination */
        .page-item.active .page-link {
            background-color: var(--emerald-dark) !important;
            border-color: var(--emerald-dark) !important;
            color: white !important;
        }

        .page-link {
            color: var(--emerald-light) !important;
        }

        /* RESPONSIVE MEDIA QUERY CONTROLE FIX */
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
                        <li class="nav-item"><a class="nav-link active" href="user.php"><i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
                        <li class="nav-item"><a class="nav-link" href="laporan.php"><i class="fa-solid fa-file-lines me-2"></i> Data Laporan</a></li>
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
                        <li class="nav-item"><a class="nav-link active" href="user.php"><i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
                        <li class="nav-item"><a class="nav-link" href="laporan.php"><i class="fa-solid fa-file-lines me-2"></i> Data Laporan</a></li>
                    </ul>
                    <a href="../logout.php" class="btn-sidebar-logout text-center mt-4" onclick="return confirm('Apakah Anda yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
                </div>
            </div>

            <div class="col-12 col-md-9 col-lg-10 ms-md-auto p-3 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold m-0 text-dark">Manajemen Data Pengguna</h2>
                        <p class="text-muted small m-0 d-none d-sm-block">Kelola informasi otentikasi akun Internal Sistem (Petugas & Admin) dan Masyarakat Terdaftar.</p>
                    </div>
                    <button class="btn btn-emerald d-md-none px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"><i class="fa-solid fa-bars"></i></button>
                </div>

                <div class="card main-card p-3 p-md-4">

                    <ul class="nav nav-tabs mb-4" id="userTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="petugas-tab" data-bs-toggle="tab" data-bs-target="#petugas-pane" type="button" role="tab"><i class="fa-solid fa-user-shield me-2"></i>Petugas</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="masyarakat-tab" data-bs-toggle="tab" data-bs-target="#masyarakat-pane" type="button" role="tab"><i class="fa-solid fa-users me-2"></i>Masyarakat</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="userTabContent">

                        <div class="tab-pane fade show active" id="petugas-pane" role="tabpanel" aria-labelledby="petugas-tab">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-bold text-dark mb-0">Daftar Akun Petugas & Admin</h6>
                                <a href="tambah_petugas.php" class="btn btn-sm btn-emerald rounded-pill px-3 py-2 small fw-semibold">
                                    <i class="fa-solid fa-plus"></i> <span class="d-none d-sm-inline ms-1">Tambah Akun</span>
                                </a>
                            </div>

                            <div class="tabel-scroll-kustom">
                                <table id="tabelPetugas" class="table table-hover align-middle mb-0 table-custom-user" style="width: 100%;">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Lengkap</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th>No. HP</th>
                                            <th>Email</th>
                                            <th>Aksi Operasional</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($data_internal as $user_internal) :
                                            $role_badge = ($user_internal['role'] === 'admin') ? 'bg-danger text-white' : 'bg-primary text-white';
                                        ?>
                                            <tr>
                                                <td class="text-muted small"><?= $no++; ?></td>
                                                <td class="fw-semibold text-dark"><?= htmlspecialchars($user_internal['nama']); ?></td>
                                                <td><?= htmlspecialchars($user_internal['username']); ?></td>
                                                <td>
                                                    <span class="badge <?= $role_badge; ?> px-2.5 py-1.5 rounded-2 small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                                        <?= $user_internal['role']; ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($user_internal['no_hp'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($user_internal['email'] ?? '-'); ?></td>
                                                <td>
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="edit_<?= $user_internal['role']; ?>.php?id=<?= $user_internal['id']; ?>" class="btn btn-sm btn-primary px-3 py-2 rounded-2 me-1 text-white" title="Edit">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </a>

                                                        <?php
                                                        $session_aktif = $_SESSION['username'] ?? $_SESSION['user'] ?? $_SESSION['nama_user'] ?? $_SESSION['nama'] ?? '';
                                                        $session_id    = $_SESSION['id_admin'] ?? $_SESSION['id_user'] ?? $_SESSION['id_petugas'] ?? '';

                                                        $is_self = false;
                                                        if (!empty($session_aktif) && $user_internal['username'] === $session_aktif) {
                                                            $is_self = true;
                                                        }
                                                        if ($user_internal['role'] === 'admin' && !empty($session_id) && $user_internal['id'] == $session_id) {
                                                            $is_self = true;
                                                        }

                                                        if ($is_self) :
                                                        ?>
                                                            <button class="btn btn-sm btn-secondary px-3 py-2 rounded-2 text-white" title="Akun Anda Sedang Aktif" disabled style="cursor: not-allowed; opacity: 0.6;">
                                                                <i class="fa-solid fa-lock"></i>
                                                            </button>
                                                        <?php else : ?>
                                                            <a href="hapus_<?= $user_internal['role']; ?>.php?id=<?= $user_internal['id']; ?>" class="btn btn-sm btn-danger px-3 py-2 rounded-2 text-white" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data <?= $user_internal['role']; ?> ini?')">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="masyarakat-pane" role="tabpanel" aria-labelledby="masyarakat-tab">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-bold text-dark mb-0">Daftar Masyarakat Terdaftar</h6>
                                <a href="tambah_masyarakat.php" class="btn btn-sm btn-emerald rounded-pill px-3 py-2 small fw-semibold">
                                    <i class="fa-solid fa-plus"></i> <span class="d-none d-sm-inline ms-1">Tambah Masyarakat</span>
                                </a>
                            </div>

                            <div class="tabel-scroll-kustom">
                                <table id="tabelMasyarakat" class="table table-hover align-middle mb-0 table-custom-user" style="width: 100%;">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th>NIK</th>
                                            <th>Nama Warga</th>
                                            <th>Username</th>
                                            <th>Alamat</th>
                                            <th>No. HP</th>
                                            <th>Email</th>
                                            <th>Aksi Operasional</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        while ($warga = mysqli_fetch_assoc($query_masyarakat)) :
                                        ?>
                                            <tr>
                                                <td class="fw-semibold text-dark"><?= htmlspecialchars($warga['nik']); ?></td>
                                                <td class="text-dark"><?= htmlspecialchars($warga['nama']); ?></td>
                                                <td><?= htmlspecialchars($warga['username']); ?></td>
                                                <td style="white-space: normal; min-width: 150px;"><?= htmlspecialchars($warga['alamat'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($warga['no_hp'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($warga['email'] ?? '-'); ?></td>
                                                <td>
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="edit_masyarakat.php?id=<?= $warga['nik']; ?>" class="btn btn-sm btn-primary px-3 py-2 rounded-2 me-1 text-white" title="Edit">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </a>

                                                        <a href="hapus_masyarakat.php?id=<?= $warga['nik']; ?>" class="btn btn-sm btn-danger px-3 py-2 rounded-2 text-white" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data warga ini?')">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // SINKRONISASI LOGIKA PAGINATION KUSTOM (Sama seperti Laporan)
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
            // Menerapkan "dom" kustom agar kontrol luar (l, f, i, p) berada di luar tabel-scroll-kustom
            const dataTableConfig = {
                "retrieve": true,
                "pagingType": "simple_numbers_no_ellipses",
                "dom": "<'row'<'col-12 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mb-2'lf>>" +
                    "<'row'<'col-12'<'tabel-scroll-kustom't>>>" +
                    "<'row'<'col-12'i><'col-12'p>>",
                "language": {
                    "search": "Cari : ",
                    "searchPlaceholder": "Ketik kata kunci...",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "zeroRecords": "Maaf, data tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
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
                }],
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100]
            };

            $('#tabelPetugas').DataTable(dataTableConfig);
            $('#tabelMasyarakat').DataTable(dataTableConfig);
        });
    </script>
</body>

</html>