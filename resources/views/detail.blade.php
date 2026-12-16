@extends('layouts.app')

@section('title', 'Detail Dessert - DessertKu')

@section('content')

<div class="container py-4">

    <a href="{{ route('katalog') }}" class="btn btn-dessert mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Katalog
    </a>

    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <div class="row g-0 align-items-center">

            <div class="col-md-6">

                <div class="p-3 p-md-4 text-center">

                    @if ($dessert->gambar)

                        @php
                            if ($dessert->nama_dessert === 'Chocolate Cookies') {
                                $urlGambar = asset('images/desserts/chocolate-cookie.jpg');
                            } elseif ($dessert->nama_dessert === 'Cheese Croissant') {
                                $urlGambar = asset('images/desserts/cheese-croissant.jpg');
                            } elseif (str_starts_with($dessert->gambar, 'desserts/')) {
                                $urlGambar = asset('storage/' . $dessert->gambar);
                            } elseif (str_starts_with($dessert->gambar, 'images/')) {
                                $urlGambar = asset($dessert->gambar);
                            } else {
                                $urlGambar = asset('images/' . $dessert->gambar);
                            }
                        @endphp

                        <img
                            src="{{ $urlGambar }}"
                            alt="{{ $dessert->nama_dessert }}"
                            class="img-fluid rounded-4 shadow"
                            style="width: 100%; height: 350px; object-fit: cover;"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div class="bg-light rounded-4 align-items-center justify-content-center"
                             style="height: 350px; display: none;">
                            <span class="fs-1">🍰</span>
                        </div>

                    @else

                        <div class="bg-light rounded-4 d-flex align-items-center justify-content-center"
                             style="height: 350px;">
                            <span class="fs-1">🍰</span>
                        </div>

                    @endif

                </div>

            </div>

            <div class="col-md-6">

                <div class="card-body p-4 p-lg-5">

                    <span class="badge mb-3"
                          style="background-color: #f3dfd0; color: #6f3d2e;">
                        {{ $dessert->kategori }}
                    </span>

                    <h2 class="fw-bold mb-3" style="color: #6f3d2e;">
                        {{ $dessert->nama_dessert }}
                    </h2>

                    <h3 class="fw-bold mb-4" style="color: #9b5d45;">
                        Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                    </h3>

                    <hr>

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-list-check me-2"></i>
                        Komposisi
                    </h5>

                    <p class="text-muted" style="line-height: 1.8;">
                        {{ $dessert->komposisi }}
                    </p>

                    <hr>

                    <p class="text-muted small mb-0">
                        Informasi produk DessertKu.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
