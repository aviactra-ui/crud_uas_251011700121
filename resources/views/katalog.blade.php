@extends('layouts.app')

@section('title', 'Katalog - DessertKu')

@section('content')

<div class="mb-4">
    <a href="{{ route('home') }}" class="btn btn-dessert">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Beranda
    </a>
</div>

<div class="text-center mb-5">
    <h1 class="fw-bold" style="color: #6f3d2e;">
        Katalog Dessert 🍰
    </h1>
    <p class="text-muted">
        Temukan berbagai pilihan dessert favorit kami.
    </p>
</div>

<div class="row g-4">

    @forelse ($desserts as $dessert)

        <div class="col-md-4">
            <a href="{{ route('dessert.show', $dessert->id) }}"
                class="text-decoration-none text-dark">

                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

            
  @if ($dessert->gambar)
    <img src="{{ asset('storage/' . $dessert->gambar) }}"
        class="card-img-top"
        style="height: 230px; object-fit: cover;"
        alt="{{ $dessert->nama_dessert }}">
@else
    <div class="bg-light text-center p-5">
        <span class="fs-1">🍰</span>
    </div>
@endif
                    <div class="card-body">
                        <h5 class="fw-bold">
                            {{ $dessert->nama_dessert }}
                        </h5>

                        <p class="text-muted">
                            {{ $dessert->komposisi }}
                        </p>

                        <p class="fw-bold" style="color: #9b5d45;">
                            Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                        </p>

                        <span class="badge text-bg-warning">
                            {{ $dessert->kategori }}
                        </span>
                    </div>

                </div>
            </a>
        </div>

    @empty
        <div class="col-12 text-center py-5">
            <h5>Belum ada data dessert.</h5>
        </div>
    @endforelse

</div>

@endsection
