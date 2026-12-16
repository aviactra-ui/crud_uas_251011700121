@extends('layouts.app')

@section('title', 'About - DessertKu')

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
            Tentang DessertKu 🍰
        </h1>

        <p class="text-muted">
            Mengenal lebih dekat katalog dessert kami.
        </p>
    </div>


    <div class="row align-items-center g-4 mb-5">

        <div class="col-md-6">

            <img
                src="https://images.unsplash.com/photo-1578985545062-69928b1d9587"
                class="img-fluid rounded-4 shadow"
                alt="Chocolate Cake"
                style="width: 100%; height: 350px; object-fit: cover;">

        </div>

        <div class="col-md-6">

            <h2 class="fw-bold mb-3" style="color: #6f3d2e;">
                Selamat Datang di DessertKu
            </h2>

            <p class="text-muted" style="line-height: 1.9;">
                DessertKu merupakan website katalog dessert yang
                menyediakan berbagai informasi makanan penutup.
                Pengunjung dapat melihat nama produk, gambar,
                harga, komposisi, dan kategori dessert.
            </p>

            <p class="text-muted" style="line-height: 1.9;">
                Website ini dibuat sebagai project Ujian Akhir
                Semester mata kuliah Rekayasa Web Praktikum
                menggunakan framework Laravel dan Bootstrap.
            </p>

            <h5 class="fw-bold mt-4" style="color: #9b5d45;">
                Tujuan Website
            </h5>

            <p class="text-muted" style="line-height: 1.9;">
                Mengembangkan sistem informasi katalog dessert
                yang mudah digunakan serta menyediakan fasilitas
                pengelolaan data bagi administrator.
            </p>

        </div>

    </div>

    <div class="text-center mb-4">
        <h2 class="fw-bold" style="color: #6f3d2e;">
            Fitur DessertKu
        </h2>

        <p class="text-muted">
            Fasilitas yang tersedia di dalam website kami.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">

                <div class="mb-3">
                    <i class="bi bi-cake2-fill fs-1"
                        style="color: #9b5d45;"></i>
                </div>

                <h5 class="fw-bold">Katalog Dessert</h5>

                <p class="text-muted mb-0">
                    Menampilkan berbagai pilihan dessert
                    beserta informasi produknya.
                </p>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">

                <div class="mb-3">
                    <i class="bi bi-gear-fill fs-1"
                        style="color: #9b5d45;"></i>
                </div>

                <h5 class="fw-bold">Pengelolaan Data</h5>

                <p class="text-muted mb-0">
                    Administrator dapat mengelola data
                    dessert melalui halaman admin.
                </p>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">

                <div class="mb-3">
                    <i class="bi bi-file-earmark-pdf-fill fs-1"
                        style="color: #9b5d45;"></i>
                </div>

                <h5 class="fw-bold">Laporan PDF</h5>

                <p class="text-muted mb-0">
                    Menyediakan fitur untuk mengunduh
                    laporan data dessert dalam format PDF.
                </p>

            </div>
        </div>

    </div>

</div>

@endsection
