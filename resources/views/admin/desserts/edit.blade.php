@extends('layouts.admin')

@section('title', 'Edit Dessert - DessertKu')
@section('heading', 'Edit Dessert')

@section('content')

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-4 p-md-5">

      
        <div class="mb-4">
            <h5 class="fw-bold" style="color: #6f3d2e;">
                <i class="bi bi-pencil-square me-2"></i>
                Form Edit Menu Dessert
            </h5>

            <p class="text-muted mb-0">
                Perbarui informasi dessert sesuai kebutuhan.
            </p>
        </div>

        <hr>


        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <strong>Periksa kembali data berikut:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        
        <form action="{{ route('admin.desserts.update', $dessert->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

     
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Nama Dessert
                </label>

                <input type="text"
                    name="nama_dessert"
                    class="form-control rounded-3"
                    value="{{ old('nama_dessert', $dessert->nama_dessert) }}"
                    placeholder="Masukkan nama dessert"
                    required>
            </div>

       
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Gambar Dessert
                </label>

                @if ($dessert->gambar)
                    <div class="mb-3">
                        <p class="text-muted small mb-2">
                            Gambar saat ini:
                        </p>

                        <img src="{{ asset('storage/' . $dessert->gambar) }}"
                            width="150"
                            height="120"
                            class="rounded-3 shadow-sm"
                            style="object-fit: cover;"
                            alt="{{ $dessert->nama_dessert }}">
                    </div>
                @else
                    <div class="mb-3 rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 150px; height: 120px; background-color: #fff1e7;">

                        <i class="bi bi-cake2 fs-1"
                            style="color: #9b5d45;"></i>

                    </div>
                @endif

                <input type="file"
                    name="gambar"
                    class="form-control rounded-3"
                    accept=".jpg,.jpeg,.png">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                </small>
            </div>

          
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Komposisi
                </label>

                <textarea name="komposisi"
                    class="form-control rounded-3"
                    rows="4"
                    placeholder="Masukkan komposisi dessert"
                    required>{{ old('komposisi', $dessert->komposisi) }}</textarea>
            </div>

         
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Harga (Rp)
                </label>

                <div class="input-group">
                    <span class="input-group-text">Rp</span>

                    <input type="number"
                        name="harga"
                        class="form-control rounded-end-3"
                        value="{{ old('harga', $dessert->harga) }}"
                        min="0"
                        required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Kategori Dessert
                </label>

                <select name="kategori"
                    class="form-select rounded-3"
                    required>

                    @foreach (['Cake', 'Pudding', 'Ice Cream', 'Pastry', 'Cookies', 'Lainnya'] as $kategori)

                        <option value="{{ $kategori }}"
                            {{ old('kategori', $dessert->kategori) == $kategori ? 'selected' : '' }}>

                            {{ $kategori }}

                        </option>

                    @endforeach

                </select>
            </div>

            <hr>

          
            <div class="d-flex flex-wrap gap-2 mt-4">

                <button type="submit"
                    class="btn text-white rounded-pill px-4"
                    style="background-color: #6f3d2e;">

                    <i class="bi bi-save me-2"></i>
                    Update Dessert

                </button>

                <a href="{{ route('admin.desserts.index') }}"
                    class="btn btn-outline-secondary rounded-pill px-4">

                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
