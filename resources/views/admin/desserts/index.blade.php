@extends('layouts.app')

@section('title', 'Katalog Dessert - DessertKu')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #6f3d2e;">
            Katalog DessertKu
        </h1>

        <p class="text-muted">
            Berbagai pilihan cake dan dessert lezat untuk menemani harimu.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($desserts as $dessert)

            <div class="col-lg-4 col-md-6">

                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">

                    @if ($dessert->gambar)

                        <img
    src="{{ asset('images/' . $dessert->gambar) }}"
    alt="{{ $dessert->nama_dessert }}"
    class="card-img-top"
    style="height: 250px; object-fit: cover;"
>
                        >

                    @else

                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 250px;">
                            <span class="fs-1">🍰</span>
                        </div>

                    @endif

                    {{-- INFORMASI DESSERT --}}
                    <div class="card-body p-4 d-flex flex-column">

                        <span class="badge align-self-start mb-3"
                              style="background-color: #f3dfd0; color: #6f3d2e;">
                            {{ $dessert->kategori }}
                        </span>

                        <h5 class="fw-bold mb-2" style="color: #6f3d2e;">
                            {{ $dessert->nama_dessert }}
                        </h5>

                        <p class="text-muted mb-3">
                            {{ Str::limit($dessert->komposisi, 90) }}
                        </p>

                        <div class="mt-auto">

                            <h5 class="fw-bold mb-3" style="color: #9b5d45;">
                                Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                            </h5>

                            <a href="{{ route('dessert.show', $dessert->id) }}"
                               class="btn btn-dessert w-100 rounded-pill">

                                <i class="bi bi-eye me-2"></i>
                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">

                <div class="fs-1 mb-3">🍰</div>

                <h5 class="fw-bold" style="color: #6f3d2e;">
                    Belum Ada Dessert Tersedia
                </h5>

                <p class="text-muted">
                    Silakan kunjungi kembali katalog kami.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Katalog Dessert - DessertKu')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #6f3d2e;">
            Katalog DessertKu
        </h1>

        <p class="text-muted">
            Berbagai pilihan cake dan dessert lezat untuk menemani harimu.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($desserts as $dessert)

            <div class="col-lg-4 col-md-6">

                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">

                    @if ($dessert->gambar)

                        <img
                            src="{{ asset('storage/' . $dessert->gambar) }}"
                            alt="{{ $dessert->nama_dessert }}"
                            class="card-img-top"
                            style="height: 250px; object-fit: cover;"
                        >

                    @else

                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 250px;">
                            <span class="fs-1">🍰</span>
                        </div>

                    @endif

                    <div class="card-body p-4 d-flex flex-column">

                        <span class="badge align-self-start mb-3"
                              style="background-color: #f3dfd0; color: #6f3d2e;">
                            {{ $dessert->kategori }}
                        </span>

                        <h5 class="fw-bold mb-2" style="color: #6f3d2e;">
                            {{ $dessert->nama_dessert }}
                        </h5>

                        <p class="text-muted mb-3">
                            {{ Str::limit($dessert->komposisi, 90) }}
                        </p>

                        <div class="mt-auto">

                            <h5 class="fw-bold mb-3" style="color: #9b5d45;">
                                Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                            </h5>

                            <a href="{{ route('dessert.show', $dessert->id) }}"
                               class="btn btn-dessert w-100 rounded-pill">

                                <i class="bi bi-eye me-2"></i>
                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">

                <div class="fs-1 mb-3">🍰</div>

                <h5 class="fw-bold" style="color: #6f3d2e;">
                    Belum Ada Dessert Tersedia
                </h5>

                <p class="text-muted">
                    Silakan kunjungi kembali katalog kami.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection
