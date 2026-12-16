@extends('layouts.admin')

@section('title', 'Data Dessert - DessertKu')
@section('heading', 'Data Dessert')

@section('content')


<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3"
                        style="background-color: #f3dfd0;">
                        <i class="bi bi-cake2-fill fs-3"
                            style="color: #6f3d2e;"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total Dessert</p>
                        <h3 class="fw-bold mb-0">
                            {{ $desserts->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1"
                    style="color: #6f3d2e;">
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar Menu Dessert
                </h5>

                <p class="text-muted mb-0">
                    Kelola seluruh data menu DessertKu.
                </p>
            </div>

            <a href="{{ route('admin.desserts.create') }}"
                class="btn text-white rounded-pill px-4"
                style="background-color: #6f3d2e;">

                <i class="bi bi-plus-circle me-2"></i>
                Tambah Dessert

            </a>

        </div>

        <div class="table-responsive">

            <table id="tabelDessert"
    class="table table-hover align-middle">

                <thead>
                    <tr style="background-color: #f3dfd0;">

                        <th class="py-3">No</th>
                        <th class="py-3">Gambar</th>
                        <th class="py-3">Nama Dessert</th>
                        <th class="py-3">Komposisi</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3 text-center">Aksi</th>

                    </tr>
                </thead>

                <tbody>

                    @forelse ($desserts as $dessert)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if ($dessert->gambar)

                                    <img src="{{ asset('storage/' . $dessert->gambar) }}"
                                        width="65"
                                        height="60"
                                        class="rounded-3"
                                        style="object-fit: cover;"
                                        alt="{{ $dessert->nama_dessert }}">

                                @else

                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="width: 65px; height: 60px; background-color: #fff1e7;">
                                        <i class="bi bi-cake2 fs-3"
                                            style="color: #9b5d45;"></i>
                                    </div>

                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $dessert->nama_dessert }}
                            </td>

                            <td>
                                <span class="text-muted">
                                    {{ $dessert->komposisi }}
                                </span>
                            </td>

                            <td class="fw-semibold"
                                style="color: #9b5d45;">
                                Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge rounded-pill px-3 py-2"
                                    style="background-color: #f3dfd0; color: #6f3d2e;">
                                    {{ $dessert->kategori }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.desserts.edit', $dessert->id) }}"
                                        class="btn btn-warning btn-sm rounded-3">

                                        <i class="bi bi-pencil-square"></i>
                                        Edit

                                    </a>

                                    <form action="{{ route('admin.desserts.destroy', $dessert->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus dessert ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-danger btn-sm rounded-3">

                                            <i class="bi bi-trash"></i>
                                            Hapus

                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="text-center py-5">

                                <i class="bi bi-inbox fs-1 text-muted"></i>

                                <p class="text-muted mt-2 mb-0">
                                    Belum ada data dessert.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
