@extends('layouts.admin')

@section('title', 'Tambah Dessert - DessertKu')
@section('heading', 'Tambah Dessert')

@section('content')

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-4 p-md-5">

        <div class="mb-4">
            <h5 class="fw-bold" style="color: #6f3d2e;">
                <i class="bi bi-plus-circle me-2"></i>
                Form Tambah Menu Dessert
            </h5>

            <p class="text-muted mb-0">
                Silakan lengkapi informasi dessert yang ingin ditambahkan.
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

   
        <form action="{{ route('admin.desserts.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

     
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Nama Dessert
                </label>

                <input type="text"
                    name="nama_dessert"
                    class="form-control rounded-3"
                    value="{{ old('nama_dessert') }}"
                    placeholder="Masukkan nama dessert"
                    required>
            </div>

         
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Gambar Dessert
                </label>

                <input type="file"
                    name="gambar"
                    class="form-control rounded-3"
                    accept=".jpg,.jpeg,.png">

                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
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
                    required>{{ old('komposisi') }}</textarea>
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
                        value="{{ old('harga') }}"
                        placeholder="Contoh: 25000"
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

                    <option value="">-- Pilih Kategori --</option>

                    <option value="Cake" {{ old('kategori') == 'Cake' ? 'selected' : '' }}>
                        Cake
                    </option>

                    <option value="Pudding" {{ old('kategori') == 'Pudding' ? 'selected' : '' }}>
                        Pudding
                    </option>

                    <option value="Ice Cream" {{ old('kategori') == 'Ice Cream' ? 'selected' : '' }}>
                        Ice Cream
                    </option>

                    <option value="Pastry" {{ old('kategori') == 'Pastry' ? 'selected' : '' }}>
                        Pastry
                    </option>

                    <option value="Cookies" {{ old('kategori') == 'Cookies' ? 'selected' : '' }}>
                        Cookies
                    </option>

                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>
                        Lainnya
                    </option>

                </select>
            </div>

            <hr>

           
            <div class="d-flex flex-wrap gap-2 mt-4">

                <button type="submit"
                    class="btn text-white rounded-pill px-4"
                    style="background-color: #6f3d2e;">

                    <i class="bi bi-save me-2"></i>
                    Simpan Dessert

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
