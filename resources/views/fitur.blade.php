
@extends('layout')

@section('content')

<!-- ===== FITUR UNGGULAN KOSTPAY ===== -->
<section class="fitur-page">
    <div class="fitur-heading">
        <h2>Fitur Unggulan KostPay</h2>
        <p>
            Dirancang untuk memberikan kemudahan dan kenyamanan
            bagi pemilik maupun penghuni kost.
        </p>
    </div>

    <div class="row align-items-center">

        <!-- DAFTAR FITUR -->
        <div class="col-lg-8">
            <div class="row fitur-list">

                <!-- Fitur 1 -->
                <div class="col-md-6">
                    <div class="fitur-item">
                        <div class="fitur-icon-box">
                            <i class="bi bi-house-gear"></i>
                        </div>

                        <div class="fitur-description">
                            <h4>Kelola Data Kamar</h4>
                            <p>
                                Tambah, edit, dan hapus kamar,
                                atur tarif, serta lihat status kamar.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 2 -->
                <div class="col-md-6">
                    <div class="fitur-item">
                        <div class="fitur-icon-box">
                            <i class="bi bi-wallet2"></i>
                        </div>

                        <div class="fitur-description">
                            <h4>Pembayaran Kost</h4>
                            <p>
                                Penghuni dapat membayar dengan
                                mudah dan aman.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 3 -->
                <div class="col-md-6">
                    <div class="fitur-item">
                        <div class="fitur-icon-box">
                            <i class="bi bi-people"></i>
                        </div>

                        <div class="fitur-description">
                            <h4>Kelola Data Penghuni</h4>
                            <p>
                                Simpan data penghuni dengan
                                lengkap dan terstruktur.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 4 -->
                <div class="col-md-6">
                    <div class="fitur-item">
                        <div class="fitur-icon-box">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <div class="fitur-description">
                            <h4>Lihat Tagihan & Riwayat</h4>
                            <p>
                                Cek tagihan dan riwayat pembayaran
                                kapan saja.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 5 -->
                <div class="col-md-6">
                    <div class="fitur-item">
                        <div class="fitur-icon-box">
                            <i class="bi bi-credit-card"></i>
                        </div>

                        <div class="fitur-description">
                            <h4>Kelola Metode Pembayaran</h4>
                            <p>
                                Atur metode pembayaran sesuai
                                kebutuhan kost.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 6 -->
                <div class="col-md-6">
                    <div class="fitur-item">
                        <div class="fitur-icon-box">
                            <i class="bi bi-bell"></i>
                        </div>

                        <div class="fitur-description">
                            <h4>Notifikasi</h4>
                            <p>
                                Dapatkan notifikasi pengingat
                                pembayaran dan informasi penting.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- GAMBAR APLIKASI -->
        <div class="col-lg-4 d-flex justify-content-end align-items-center">
            <img
                src="{{ asset('images/kost3.png') }}"
                alt="Tampilan aplikasi KostPay"
                class="fitur-phone"
            >
        </div>

    </div>
</section>

@endsection
