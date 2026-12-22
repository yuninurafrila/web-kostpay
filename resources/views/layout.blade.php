
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KostPay - Pengelolaan Kost</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Serif:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --merah: #a51630;
            --merah-gelap: #850e25;
            --pink: #f8e9ec;
            --putih: #ffffff;
            --teks: #6d2432;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 75px;
        }

        body {
            margin: 0;
            font-family: 'Roboto Serif', serif;
            color: var(--teks);
            background: var(--putih);
        }

        section {
            scroll-margin-top: 75px;
        }

        .navbar-custom {
            background: var(--merah);
            padding: 8px 4%;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 20px;
        }

        .navbar-brand i {
            margin-right: 5px;
        }

        .navbar-custom .nav-link {
            color: white !important;
            font-size: 13px;
            margin: 0 10px;
            position: relative;
        }

        .navbar-custom .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: white;
            transition: .3s;
        }

        .navbar-custom .nav-link:hover::after {
            width: 100%;
        }

        .navbar-toggler {
            border-color: white;
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        .hero {
            background: var(--pink);
            padding: 40px 6%;
            min-height: 340px;
            display: flex;
            align-items: center;
        }

        .hero h1 {
            color: var(--merah);
            font-size: clamp(25px, 3vw, 38px);
            font-weight: 700;
            line-height: 1.15;
        }

        .hero p {
            color: #a75c68;
            font-size: 14px;
            line-height: 1.7;
        }

        .hero-image {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
        }

        .section-padding {
            padding: 45px 6%;
        }

        .section-title {
            color: var(--merah);
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .section-subtitle {
            font-size: 14px;
            color: #a75c68;
            margin-bottom: 25px;
        }

        .btn-kostpay {
            display: inline-block;
            background: var(--merah);
            color: white;
            padding: 9px 17px;
            border-radius: 7px;
            font-size: 12px;
            text-decoration: none;
            transition: .3s;
        }

        .btn-kostpay:hover {
            background: var(--merah-gelap);
            color: white;
            transform: translateY(-2px);
        }

        .feature-card {
            height: 100%;
            padding: 20px 12px;
            text-align: center;
            background: white;
            border: 1px solid #ead9dd;
            border-radius: 9px;
            box-shadow: 0 3px 8px rgba(80, 20, 35, .06);
        }

        .feature-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background:  #d7f2fb;
            border-radius: 8px;
            color: var(--merah);
            font-size: 19px;
            margin-bottom: 12px;
        }

        .feature-card h5 {
            font-size: 15px;
            font-weight: 700;
            color: var(--merah);
        }

        .feature-card p {
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .process-section {
            background: var(--pink);
            padding: 28px 5%;
            border-radius: 12px;
        }

        .process-card {
            background: white;
            padding: 17px 13px;
            height: 100%;
            border-radius: 9px;
            position: relative;
        }

        .process-number {
            width: 25px;
            height: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eadde0;
            border-radius: 50%;
            color: var(--merah);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .process-card h5 {
            color: var(--merah);
            font-size: 15px;
            font-weight: 700;
        }

        .process-card p {
            font-size: 12px;
            line-height: 1.6;
        }

        .cta-section {
            background: var(--merah);
            color: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .cta-section h2 {
            font-size: 23px;
            font-weight: 700;
        }

        .cta-section p {
            font-size: 13px;
        }

        .cta-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .btn-white {
            display: inline-block;
            background: white;
            color: var(--merah);
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            font-weight: 700;
        }

        .about-section {
            padding: 45px 6%;
        }

        .about-text {
            font-size: 13px;
            line-height: 1.8;
        }

        .benefit-box {
            background: var(--pink);
            border-radius: 9px;
            padding: 17px 8px;
            height: 100%;
            text-align: center;
        }

        .benefit-box i {
            display: block;
            color: var(--merah);
            font-size: 23px;
            margin-bottom: 10px;
        }

        .benefit-box h6 {
            color: var(--merah);
            font-weight: 700;
            font-size: 13px;
        }

        .benefit-box p {
            font-size: 11px;
            margin-bottom: 0;
        }

        .footer {
            background: var(--merah);
            color: white;
            padding: 30px 6% 15px;
        }

        .footer h5,
        .footer h6 {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .footer p,
        .footer a {
            color: white;
            font-size: 12px;
            line-height: 1.8;
        }

        .footer a {
            display: block;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.3);
            margin-top: 20px;
            padding-top: 12px;
            text-align: center;
            font-size: 11px;
        }
        .logo-kostpay {
            height: 40px;
            width: auto;
            object-fit: contain;
        }
        .nama-kostpay {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: bold;
            color: white;
        }

        @media (max-width: 767px) {
            .hero {
                padding: 35px 7%;
                text-align: center;
            }

            .hero-image {
                width: 120%;
                max-width: 700px;
                height: auto;
                max-height: none;
                object-fit: contain;
                margin-top: 30px;
                transform: scale(1.1);
            }

            .section-padding,
            .about-section {
                padding: 35px 6%;
            }

            .section-title {
                font-size: 22px;
            }

            .navbar-custom .nav-link {
                margin: 5px 0;
            }

            .cta-image {
                height: 180px;
            }
        }

        /* ===== HALAMAN FITUR ===== */
    .fitur-page {
        position: relative;
        overflow: hidden;
        background: #fff;
        padding: 35px 5%;
        min-height: 580px;
    }

    .fitur-page::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -60px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: #a51630;
    }

    .fitur-heading {
        position: relative;
        z-index: 1;
        margin-bottom: 25px;
    }

    .fitur-heading h2 {
        color: #a51630;
        font-size: 28px;
        font-weight: 700;
    }

    .fitur-heading p {
        color: #a51630;
        font-size: 14px;
        max-width: 500px;
    }

    .fitur-list {
        position: relative;
        z-index: 1;
    }

    .fitur-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 25px;
    }

    .fitur-icon-box {
        flex: 0 0 85px;
        height: 85px;
        background: #d7f2fb;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fitur-icon-box i {
        font-size: 42px;
        color: #203c48;
    }

    .fitur-description h4 {
        color: #a51630;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .fitur-description p {
        color: #a51630;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 0;
    }

    .fitur-phone {
        width: 100%;
        max-width: 350px;
        height: 430px;
        object-fit: contain;
        position: relative;
        z-index: 1;
         transform: translateX(145px);
    }

    .fitur-bottom {
        background: #a51630;
        color: white;
        padding: 25px 5%;
        text-align: center;
    }

    .fitur-bottom h3 {
        font-size: 23px;
        font-weight: 700;
    }

    .fitur-bottom p {
        font-size: 14px;
        margin-bottom: 15px;
    }

    .fitur-bottom a {
        background: white;
        color: #a51630;
        padding: 9px 18px;
        border-radius: 7px;
        text-decoration: none;
        display: inline-block;
        font-size: 13px;
        font-weight: 700;
    }

    @media (max-width: 767px) {
        .fitur-page {
            padding: 30px 6%;
        }

        .fitur-heading h2 {
            font-size: 24px;
        }

        .fitur-item {
            gap: 12px;
            margin-bottom: 22px;
        }

        .fitur-icon-box {
            flex-basis: 65px;
            height: 65px;
        }

        .fitur-icon-box i {
            font-size: 32px;
        }

        .fitur-description h4 {
            font-size: 16px;
        }

        .fitur-description p {
            font-size: 12px;
        }

        .fitur-phone {
            height: 300px;
            margin-top: 10px;
        }
    }
</style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid">

            <a class="navbar-brand" href="#beranda">
                <img src="{{ asset('images/logo.png') }}"
                    alt="Logo KostPay"
                    class="logo-kostpay">
                    <span class="nama-kostpay">KostPay</span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuKostPay"
                    aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuKostPay">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/fitur') }}">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#cara-kerja') }}">Cara Kerja</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- KONTEN WELCOME -->
    @yield('content')

    <!-- FOOTER -->
    <footer class="footer">
        <div class="row g-4">

            <div class="col-md-4">
                <h5 class="d-flex align-items-center">
                    <img src="{{ asset('images/logo.png') }}"
                        alt="Logo KostPay"
                        class="logo-kostpay">
                    <span class="nama-kostpay">KostPay</span>
                </h5>
                <p>
                    Solusi untuk mengelola kamar, penghuni, dan pembayaran
                    kost dengan lebih mudah di wilayah Indramayu.
                </p>

                <h6>Keunggulan</h6>
                <p><i class="bi bi-clock me-2"></i>Hemat Waktu</p>
                <p><i class="bi bi-shield-check me-2"></i>Data Terorganisasi</p>
                <p><i class="bi bi-wallet2 me-2"></i>Pembayaran Praktis</p>
            </div>

            <div class="col-6 col-md-4">
                <h6>Navigasi</h6>
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang KostPay</a>
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
            </div>

            <div class="col-6 col-md-4">
                <h6>Layanan</h6>
                <a href="#pemilik">Kelola Kamar</a>
                <a href="#penghuni">Data Penghuni</a>
                <a href="#fitur">Tagihan dan Pembayaran</a>
                <a href="#fitur">Riwayat Pembayaran</a>
            </div>

        </div>

        <div class="footer-bottom">
            &copy; {{ date('Y') }} KostPay
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
