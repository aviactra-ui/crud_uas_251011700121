@extends('layouts.app')

@section('title', 'Login Admin - DessertKu')

@section('content')

<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-md-5 col-lg-4">

        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <h2 style="color: #6f3d2e;">🍰 DessertKu</h2>
                    <h5 class="fw-bold mt-3">Login Administrator</h5>
                    <p class="text-muted">Silakan masuk untuk mengelola data dessert.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username"
                            class="form-control"
                            placeholder="Masukkan username"
                            value="{{ old('username') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                            class="form-control"
                            placeholder="Masukkan password" required>
                    </div>

                    <button type="submit" class="btn btn-dessert w-100">
                        Login
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="text-decoration-none">
                        Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
