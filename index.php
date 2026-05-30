<?php
session_start();

// Jika user sudah login, langsung dialihkan ke dashboard masing-masing
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'masyarakat') {
        header("Location: masyarakat/dashboard.php");
    } elseif ($_SESSION['role'] == 'petugas') {
        header("Location: petugas/dashboard.php");
    } elseif ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Si Pesat - Layanan Pengaduan Digital Desa Langlang</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome v6 Kit -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Framework Animasi: AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Bootstrap v5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="crossorigin">

    <!-- Bootstrap v5.3 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="crossorigin"></script>

    <style>
        :root {
            --emerald-dark: #064e3b;
            --neutral-bg: #fafafa;
            --neutral-card: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --soft-white: #ffffff;
            --border-color: #e5e7eb;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--neutral-bg);
            color: var(--text-main);
        }

        /* CUSTOM UTILITY & COLORS */
        .bg-emerald-dark { background-color: var(--emerald-dark); }
        .text-emerald-dark { color: var(--emerald-dark); }
        .text-main { color: var(--text-main); }
        .text-muted-custom { color: var(--text-muted); }

        /* BUTTON LOGIN - CSS ORIGINAL */
        .link-login-btn {
            color: var(--emerald-dark);
            background-color: var(--soft-white);
            font-weight: 700;
            text-decoration: none;
            padding: 7px 35px;
            border-radius: 50px;
            display: inline-block;
            margin: 7px 0;
            transition: all 0.2s ease;
        }
        .link-login-btn:hover {
            background-color: #f0fdf4 !important;
            transform: translateY(-1px);
        }

        /* BUTTON CTA - CSS ORIGINAL */
        .cta-action-btn {
            background-color: var(--emerald-dark);
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 20px rgba(6, 78, 59, 0.15);
            transition: transform 0.2s, box-shadow 0.2s, color 0.2s;
        }
        .cta-action-btn:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(6, 78, 59, 0.25);
        }

        /* CARD STYLE */
        .interactive-card, .node-box {
            background-color: var(--neutral-card);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        .interactive-card:hover {
            border-color: var(--emerald-dark);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        /* CUSTOM TIMELINE CONNECTOR */
        .timeline-side { position: relative; }
        .timeline-side::before {
            content: '';
            position: absolute;
            left: 36px;
            top: 24px;
            bottom: 24px;
            width: 2px;
            background-color: var(--border-color);
        }
        @media (max-width: 992px) {
            .timeline-side::before { left: 16px; }
            .link-login-btn {
            color: var(--emerald-dark);
            background-color: var(--soft-white);
            font-weight: 700;
            text-decoration: none;
            padding: 6px 28px;
            border-radius: 50px;
            display: inline-block;
            margin: 4px 0;
            transition: all 0.2s ease;
        }
        }

        .icon-circle {
            width: 34px;
            height: 34px;
            background-color: var(--neutral-card);
            border: 2px solid var(--border-color);
            color: var(--text-muted);
            z-index: 2;
            transition: all 0.3s ease;
        }

        /* TIMELINE HOVER INTERACTION */
        .timeline-node:hover .icon-circle {
            background-color: var(--emerald-dark);
            border-color: var(--emerald-dark);
            color: white;
        }
        .timeline-node:hover .node-box {
            border-color: var(--emerald-dark);
            transform: translateX(4px);
        }
    </style>
</head>

<body class="overflow-x-hidden row-gap-0">

    <!-- NAVBAR AREA -->
    <nav class="navbar-holder position-fixed top-0 start-0 w-100 bg-emerald-dark z-3" style="box-shadow: 0 4px 20px rgba(6, 78, 59, 0.15);">
        <!-- px-4 memberikan ruang kanan-kiri di HP agar logo & tombol tidak nempel ke pinggir -->
        <div class="container px-4 px-md-0" style="max-width: 1100px;">
            <div class="d-flex justify-content-between align-items-center py-3">
                <div class="fs-4 fw-bold text-white lh-base" style="letter-spacing: -0.5px;">
                    Si Pesat<i class="fa-solid fa-bullhorn ms-2"></i>
                </div>
                <a href="login.php" class="link-login-btn">Login</a>
            </div>
        </div>
    </nav>

    <!-- MAIN HERO CONTAINER -->
    <!-- Tambahan px-4 membuat teks hero rapi di HP -->
    <header class="container px-4 px-md-0" style="max-width: 1100px; margin-top: 160px; margin-bottom: 100px;">
        <div class="col-12" data-aos="fade-up" data-aos-duration="800">
            <h1 class="fw-bold text-main mb-4" style="font-size: calc(1.8rem + 1.5vw); line-height: 1.2; letter-spacing: -1.5px;">
                Suaramu, <span class="text-emerald-dark">Aksi Nyata</span> Untuk Desa.
            </h1>
            <p class="text-muted-custom mb-4 lh-base fs-5" style="max-width: 600px;">
                Sistem pengaduan masyarakat Desa Langlang. Laporkan isu infrastruktur, fasilitas publik, atau administrasi layanan sosial dalam hitungan detik secara transparan.
            </p>
            <a href="login.php" class="cta-action-btn">
                Tulis Pengaduan Anda <i class="fa-solid fa-pen-to-square"></i>
            </a>
        </div>
    </header>

    <!-- SECTION INFO PROFIL & TIMELINE JALUR PELAYANAN -->
    <!-- Tambahan px-4 menjamin card profil & alur kerja di mobile tidak menempel ke border HP -->
    <section class="container px-4 px-md-0" style="max-width: 1100px; margin-bottom: 140px;">
        <h2 class="fw-bold text-main mb-4" data-aos="fade-right" style="font-size: 1.85rem; letter-spacing: -0.8px;">
            Profil & Alur Kerja Pelayanan
        </h2>

        <!-- GRID SPLIT UTAMA -->
        <div class="row g-5">

            <!-- SISI KIRI: STACK CARD (PROFIL + VISI MISI) -->
            <div class="col-12 col-lg-5 d-flex flex-column gap-4">

                <!-- Card 1: Profil Daerah -->
                <div class="interactive-card p-4 rounded-4" data-aos="fade-up" data-aos-duration="700">
                    <h3 class="fs-5 fw-bold text-main mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-mountain-sun text-emerald-dark"></i> Desa Langlang
                    </h3>
                    <p class="text-muted-custom lh-base mb-0" style="font-size: 0.95rem;">
                        Terletak di Kecamatan Singosari, Kabupaten Malang. Sebagai wujud transparansi publik, Balai Desa Langlang berkomitmen memanfaatkan ekosistem digital untuk memproses aspirasi dan aduan warga dengan responsif, cepat, dan terukur.
                    </p>

                    <div class="row g-3 pt-1 mt-2 border-top" style="border-color: var(--border-color) !important;">
                        <div class="col-6">
                            <h4 class="fs-4 fw-bold text-emerald-dark mb-1">100%</h4>
                            <p class="text-muted-custom m-0" style="font-size: 0.8rem;">Transparansi Alur</p>
                        </div>
                        <div class="col-6">
                            <h4 class="fs-4 fw-bold text-emerald-dark mb-1">Real-Time</h4>
                            <p class="text-muted-custom m-0" style="font-size: 0.8rem;">Pelacakan Status</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Visi & Misi -->
                <div class="interactive-card p-4 rounded-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
                    <h3 class="fs-5 fw-bold text-main mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-bullseye text-emerald-dark"></i> Visi & Misi Pelayanan
                    </h3>

                    <h4 class="text-main fw-bold mb-2" style="font-size: 0.95rem;">Visi:</h4>
                    <p class="text-muted-custom lh-base mb-3" style="font-size: 0.95rem;">
                        Mewujudkan tata kelola pelayanan desa yang cepat, transparan, serta berorientasi penuh pada efisiensi layanan masyarakat berbasis digital.
                    </p>

                    <h4 class="text-main fw-bold mb-2" style="font-size: 0.95rem;">Misi Utama:</h4>
                    <ul class="list-unstyled m-0 d-flex flex-column gap-2" style="font-size: 0.93rem;">
                        <li class="position-relative ps-4 text-muted-custom lh-sm">
                            <i class="fa-solid fa-check-double text-emerald-dark position-absolute start-0 top-0 mt-1" style="font-size: 0.9rem;"></i> 
                            Memangkas birokrasi pengaduan publik.
                        </li>
                        <li class="position-relative ps-4 text-muted-custom lh-sm">
                            <i class="fa-solid fa-check-double text-emerald-dark position-absolute start-0 top-0 mt-1" style="font-size: 0.9rem;"></i> 
                            Menyediakan wadah aspirasi yang inklusif.
                        </li>
                        <li class="position-relative ps-4 text-muted-custom lh-sm">
                            <i class="fa-solid fa-check-double text-emerald-dark position-absolute start-0 top-0 mt-1" style="font-size: 0.9rem;"></i> 
                            Mempercepat validasi dan penanganan di lapangan.
                        </li>
                    </ul>
                </div>

            </div>

            <!-- SISI KANAN: ALUR PROSES ADUAN (CONNECTED TIMELINE) -->
            <div class="col-12 col-lg-7 timeline-side ps-lg-4">

                <!-- Step 1 -->
                <div class="timeline-node d-flex gap-3 gap-lg-4 position-relative mb-4" data-aos="fade-left" data-aos-duration="600">
                    <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0 ms-lg-3">1</div>
                    <div class="node-box p-4 rounded-4 w-100">
                        <h4 class="fw-bold text-main mb-2" style="font-size: 1.05rem;">Kirim Laporan</h4>
                        <p class="text-muted-custom lh-base m-0" style="font-size: 0.9rem;">Masuk ke portal warga lalu tulis pengaduan Anda mengenai masalah infrastruktur atau fasilitas umum secara detail beserta bukti foto pendukung.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="timeline-node d-flex gap-3 gap-lg-4 position-relative mb-4" data-aos="fade-left" data-aos-duration="600" data-aos-delay="100">
                    <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0 ms-lg-3">2</div>
                    <div class="node-box p-4 rounded-4 w-100">
                        <h4 class="fw-bold text-main mb-2" style="font-size: 1.05rem;">Validasi & Verifikasi</h4>
                        <p class="text-muted-custom lh-base m-0" style="font-size: 0.9rem;">Admin pusat Balai Desa akan memeriksa kesesuaian berkas laporan Anda dalam hitungan jam untuk kemudian divalidasi ke sistem.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="timeline-node d-flex gap-3 gap-lg-4 position-relative mb-4" data-aos="fade-left" data-aos-duration="600" data-aos-delay="200">
                    <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0 ms-lg-3">3</div>
                    <div class="node-box p-4 rounded-4 w-100">
                        <h4 class="fw-bold text-main mb-2" style="font-size: 1.05rem;">Tindak Lanjut Lapangan</h4>
                        <p class="text-muted-custom lh-base m-0" style="font-size: 0.9rem;">Laporan diteruskan langsung ke instansi atau unit kerja terkait (RT/RW/Kasun) untuk mulai dikerjakan dan diperbaiki di area tujuan.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="timeline-node d-flex gap-3 gap-lg-4 position-relative" data-aos="fade-left" data-aos-duration="600" data-aos-delay="300">
                    <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0 ms-lg-3">4</div>
                    <div class="node-box p-4 rounded-4 w-100">
                        <h4 class="fw-bold text-main mb-2" style="font-size: 1.05rem;">Selesai & Lacak</h4>
                        <p class="text-muted-custom lh-base m-0" style="font-size: 0.9rem;">Warga menerima notifikasi penyelesaian serta lampiran foto hasil akhir kerja langsung melalui dashboard akun masing-masing.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- FOOTER AREA -->
    <footer class="bg-emerald-dark py-5">
        <div class="container px-4 px-md-0" style="max-width: 1100px;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-center text-md-start">
                <div>
                    <h4 class="fs-6 fw-bold text-white mb-1">Pemerintah Desa Langlang</h4>
                    <p class="m-0 text-white-50" style="font-size: 0.88rem;">Kecamatan Singosari, Kabupaten Malang, Jawa Timur</p>
                </div>
                <div>
                    <a href="login.php" class="text-white-50 text-decoration-none fw-medium footer-link" style="font-size: 0.88rem;">
                        &copy; <?= date('Y'); ?> Project Akhir Mata Kuliah Basis Data.
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Framework Animasi: AOS JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            disable: 'mobile'
        });
    </script>
</body>

</html>