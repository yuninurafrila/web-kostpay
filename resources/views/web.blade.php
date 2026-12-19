@extends('layout')
@section('content')
<!-- ===== BERANDA / HERO ===== -->
<section id="beranda" class="hero">
    <div class="container-fluid">
        <div class="row align-items-center g-4">

            <div class="col-md-6">
                <p class="mb-1">Solusi Digital Untuk Pengelolaan Kost</p>

                <h1>
                    Kelola Kamar Kost dan Pembayaran Dalam Satu Sistem
                </h1>

                <p class="mt-3">
                    KostPay adalah sistem digital yang memudahkan pemilik
                    kost untuk mengelola kamar, penghuni, dan pembayaran
                    secara praktis, serta membantu penghuni melakukan
                    pembayaran kost dengan aman dan cepat.
                </p>

                
                <a href="{{ url('/fitur') }}" class="btn-kostpay">
                    Lihat Fitur <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="col-md-6 text-center">
                <img src="{{ asset('images/kost2.png') }}"
                     alt="Tampilan aplikasi KostPay"
                     class="hero-image">
            </div>

        </div>
    </div>
</section>


<!-- ===== FITUR UNGGULAN ===== -->
<section id="fitur" class="section-padding">
    <div class="container-fluid">
        <div class="row g-4">

            <div class="col-6 col-md-3">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="bi bi-house-check"></i>
                    </div>
                    <h5 class="fw-bold">Kelola Kamar dengan Mudah</h5>
                    <p class="small">
                        Tambah, edit, dan pantau kamar secara lebih mudah.
                    </p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="fw-bold">Catat Data Penghuni</h5>
                    <p class="small">
                        Kelola data penghuni berdasarkan kamar dengan rapi.
                    </p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <h5 class="fw-bold">Pembayaran Fleksibel</h5>
                    <p class="small">
                        Mendukung pilihan metode pembayaran yang tersedia.
                    </p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold">Aman dan Terpercaya</h5>
                    <p class="small">
                        Informasi dikelola dengan lebih teratur.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ===== CARA KERJA ===== -->
<section id="cara-kerja" class="section-padding pt-0">
    <div class="container-fluid process-section">

        <h2 class="section-title">Bagaimana Cara Kerjanya?</h2>

        <div class="row g-3 mt-2">

            <div class="col-6 col-lg-3">
                <div class="process-card">
                    <div class="process-number">1</div>
                    <div class="feature-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h5>Daftar Akun</h5>
                    <p>
                        Buat akun sebagai pemilik atau penghuni
                        untuk mulai menggunakan KostPay.
                    </p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="process-card">
                    <div class="process-number">2</div>
                    <div class="feature-icon">
                        <i class="bi bi-house-gear"></i>
                    </div>
                    <h5>Kelola Kamar</h5>
                    <p>
                        Pemilik mengatur kamar, data penghuni,
                        tarif, dan informasi kost.
                    </p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="process-card">
                    <div class="process-number">3</div>
                    <div class="feature-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h5>Lakukan Pembayaran</h5>
                    <p>
                        Penghuni melihat tagihan dan memilih
                        metode pembayaran yang tersedia.
                    </p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="process-card">
                    <div class="process-number">4</div>
                    <div class="feature-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <h5>Pantau Pembayaran</h5>
                    <p>
                        Lihat status tagihan dan riwayat
                        pembayaran dengan mudah.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ===== AJAKAN UNTUK PEMILIK KOST ===== -->
<section class="section-padding pt-0" id="pemilik">
    <div class="container-fluid">
        <div class="row align-items-center cta-section">

            <div class="col-md-8 p-4">
                <h2>
                    Kelola Kost Anda dengan Lebih Mudah Bersama KostPay
                </h2>

                <p>
                    Mulai sekarang dan rasakan kemudahannya!
                </p>

                <button type="button" class="btn-white" onclick="bukaCaptcha()">
                    Download Aplikasi <i class="bi bi-arrow-right"></i>
                </button>

                <!-- MODAL CAPTCHA -->
                <div class="modal fade" id="captchaModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4">
                        
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">
                                    Verifikasi Download
                                </h5>
                                <button type="button" class="btn-close"
                                    data-bs-dismiss="modal"></button>
                            </div>
                        
                            <div class="modal-body text-center p-4">
                            
                                <i class="bi bi-shield-lock fs-1"
                                    style="color:#9E182B"></i>
                            
                                <h5 class="mt-3">Selesaikan CAPTCHA</h5>
                            
                                <p class="text-muted">
                                    Jawab pertanyaan berikut untuk mengunduh aplikasi KostPay.
                                </p>
                            
                                <div class="p-3 rounded-3 mb-3"
                                    style="background:#f8e9ec">
                            
                                    <h2 id="soalCaptcha" class="fw-bold"
                                        style="color:#9E182B"></h2>
                            
                                </div>
                            
                                <input type="number"
                                    id="jawabanCaptcha"
                                    class="form-control text-center"
                                    placeholder="Masukkan jawaban">
                            
                                <div id="pesanCaptcha" class="mt-2 small"></div>
                            
                                <button class="btn w-100 mt-3 text-white"
                                    style="background:#9E182B"
                                    onclick="cekCaptcha()">
                                    Verifikasi & Download
                                </button>
                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 p-0">
                <img src="{{ asset('images/kost.png') }}"
                     alt="Bangunan kost"
                     class="cta-image">
            </div>

        </div>
    </div>
</section>


<!-- ===== TENTANG KOSTPAY ===== -->
<section id="tentang" class="about-section">
    <div class="container-fluid">

        <h2 class="section-title">Tentang KostPay</h2>

        <p class="section-subtitle">
            Solusi Digital untuk Pengelolaan Kamar dan Pembayaran Kost
        </p>

        <div class="row g-4 align-items-center">

            <div class="col-md-5">
                <div class="row g-3">

                    <div class="col-6">
                        <div class="benefit-box">
                            <i class="bi bi-person-check"></i>
                            <h6>Dukungan Pelanggan</h6>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="benefit-box">
                            <i class="bi bi-shield-check"></i>
                            <h6>Aman dan Terpercaya</h6>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="benefit-box">
                            <i class="bi bi-clock-history"></i>
                            <h6>Hemat Waktu</h6>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="benefit-box">
                            <i class="bi bi-phone"></i>
                            <h6>Mudah Digunakan</h6>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-md-7">
                <p class="about-text">
                    KostPay adalah sistem digital yang dirancang untuk
                    memudahkan pemilik kost dalam mengelola data penghuni,
                    kamar, dan pembayaran secara lebih praktis dan
                    terorganisasi. Penghuni dapat melihat informasi tagihan,
                    memilih metode pembayaran yang tersedia, serta memantau
                    riwayat pembayaran. Dengan KostPay, pengelolaan kost
                    diharapkan menjadi lebih mudah, teratur, dan efisien.
                </p>
            </div>

        </div>


        <!-- ===== KEUNGGULAN KAMI ===== -->
        <div class="mt-5">
            <h2 class="section-title">Keunggulan Kami</h2>

            <p class="section-subtitle">
                Kenapa Memilih KostPay?
            </p>

            <div class="row g-3">

                <div class="col-6 col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-lightning"></i>
                        </div>
                        <h5>Mudah Digunakan</h5>
                        <p>
                            Tampilan sederhana dan mudah dipahami
                            oleh pengguna.
                        </p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Aman dan Terpercaya</h5>
                        <p>
                            Membantu menjaga informasi agar
                            dikelola secara teratur.
                        </p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h5>Hemat Waktu</h5>
                        <p>
                            Mempermudah pencatatan kamar dan
                            pembayaran kost.
                        </p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h5>Dukungan Pelanggan</h5>
                        <p>
                            Fitur bantuan untuk mendukung
                            penggunaan aplikasi.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>


<script src="{{ asset('js/capcha.js') }}"></script>
@endsection
