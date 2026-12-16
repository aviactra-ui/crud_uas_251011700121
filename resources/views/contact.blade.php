@extends('layouts.app')

@section('title', 'Contact - DessertKu')

@section('content')

<div class="mb-4">
    <a href="{{ route('home') }}"
        class="btn btn-dessert">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Beranda
    </a>
</div>

<div class="container py-5">


    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #6f3d2e;">
            Hubungi Kami
        </h1>

        <p class="text-muted">
            Kami senang bisa terhubung dengan pengunjung DessertKu.
        </p>
    </div>


    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <h4 class="fw-bold mb-4 text-center"
                        style="color: #6f3d2e;">
                        Informasi Kontak
                    </h4>

                 
                    <div class="d-flex align-items-center mb-4">

                        <div class="me-3">
                            <i class="bi bi-envelope-fill fs-2"
                                style="color: #9b5d45;"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>

                            <a href="mailto:dessertku@gmail.com"
                                class="text-muted text-decoration-none">
                                dessertku@gmail.com
                            </a>
                        </div>

                    </div>

                    <hr>

                 
                    <div class="d-flex align-items-center mb-4">

                        <div class="me-3">
                            <i class="bi bi-whatsapp fs-2"
                                style="color: #25D366;"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">WhatsApp</h6>

                            <a href="https://wa.me/628xxxxxxxxxx"
                                target="_blank"
                                class="text-muted text-decoration-none">
                                Hubungi kami melalui WhatsApp
                            </a>
                        </div>

                    </div>

                    <hr>

                 
                    <div class="d-flex align-items-center mb-4">

                        <div class="me-3">
                            <i class="bi bi-geo-alt-fill fs-2"
                                style="color: #9b5d45;"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">Lokasi</h6>
                            <p class="text-muted mb-0">
                                Indonesia
                            </p>
                        </div>

                    </div>

                    <hr>

                    <!-- Instagram -->
                    <div class="d-flex align-items-center">

                        <div class="me-3">
                            <i class="bi bi-instagram fs-2"
                                style="color: #c13584;"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">Instagram</h6>

                            <a href="https://instagram.com/dessertku"
                                target="_blank"
                                class="text-muted text-decoration-none">
                                @dessertku
                            </a>
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>

   
    <div class="text-center mt-5">
        <h5 class="fw-bold" style="color: #6f3d2e;">
            Terima Kasih Telah Mengunjungi DessertKu 🍰
        </h5>

        <p class="text-muted">
            Semoga Anda menemukan dessert favorit di website kami.
        </p>
    </div>

</div>

@endsection

