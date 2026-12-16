@extends('layouts.app')

@section('title', 'Beranda - DessertKu')

@section('content')

<style>
    .hero-dessert {
        min-height: 520px;
        display: flex;
        align-items: center;
        padding: 60px;
        border-radius: 20px;
        overflow: hidden;

        background:
            linear-gradient(
                90deg,
                rgba(65, 32, 20, 0.85),
                rgba(65, 32, 20, 0.35),
                rgba(65, 32, 20, 0.05)
            ),
            url('/images/cake%20(5).jpg')
            center/cover no-repeat;
    }

    .hero-content {
        max-width: 580px;
        color: white;
    }

    .hero-content h1 {
        font-size: 55px;
        font-weight: bold;
        line-height: 1.2;
    }

    .hero-content p {
        font-size: 19px;
        margin-top: 20px;
    }

    .btn-hero {
        display: inline-block;
        background-color: #6f3d2e;
        color: white;
        padding: 13px 30px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 15px;
        transition: 0.3s;
    }

    .btn-hero:hover {
        background-color: #9b5d45;
        color: white;
        transform: translateY(-3px);
    }

    .slogan-dessert {
        background-color: #f3dfd0;
        padding: 35px 15px;
        border-radius: 15px;
        margin-top: 30px;
    }

    @media (max-width: 768px) {
        .hero-dessert {
            min-height: 450px;
            padding: 30px;
            background-position: center;
        }

        .hero-content h1 {
            font-size: 38px;
        }

        .hero-content p {
            font-size: 16px;
        }
    }
</style>

<div class="hero-dessert">

    <div class="hero-content">

        <h1>
            Selamat Datang di
            <span style="color: #f3dfd0;">DessertKu</span>
        </h1>

        <p>
            Temukan berbagai pilihan dessert lezat
            dengan rasa istimewa dan bahan berkualitas.
        </p>

        <a href="{{ route('katalog') }}" class="btn-hero">
            Jelajahi Dessert
            <i class="bi bi-arrow-right ms-2"></i>
        </a>

    </div>

</div>

<div class="slogan-dessert text-center">

    <h2 class="fw-bold" style="color: #6f3d2e;">
        Manisnya Setiap Momen ❤️
    </h2>

    <p class="text-muted mb-0">
        DessertKu hadir untuk menemani hari-harimu
        dengan berbagai pilihan hidangan manis.
    </p>

</div>

@endsection

