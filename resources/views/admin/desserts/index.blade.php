@extends('layouts.admin')

@section('title', 'Data Dessert - DessertKu')
@section('heading', 'Data Dessert')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold">Daftar Menu Dessert</h5>
                <p class="text-muted mb-0">Kelola data menu dessert.</p>
            </div>

            <a href="{{ route('admin.desserts.create') }}"
                class="btn btn-dessert">
                + Tambah Dessert
            </a>
        </div>

        <div class="table-responsive">
            <table id="tabelDessert"
                class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Dessert</th>
                        <th>Komposisi</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($desserts as $dessert)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="text-center">
                                @if ($dessert->gambar)
                                    @php
                                        $gambar = $dessert->gambar;

                                        $gambarKhusus = [
                                            'desserts/cheese-croissant.jpg',
                                            'desserts/chocolate-cookie.jpg',
                                        ];

                                        $pathGambar = str_contains($gambar, '/')
                                            ? $gambar
                                            : 'desserts/' . $gambar;

                                        $urlGambar = in_array($pathGambar, $gambarKhusus)
                                            ? asset('images/' . $pathGambar)
                                            : asset('storage/' . $pathGambar);
                                    @endphp

                                    <img src="{{ $urlGambar }}"
                                        alt="{{ $dessert->nama_dessert }}"
                                        width="70"
                                        height="60"
                                        style="object-fit: cover; border-radius: 8px;"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                                    <span style="display:none;">🍰</span>
                                @else
                                    🍰
                                @endif
                            </td>

                            <td>{{ $dessert->nama_dessert }}</td>

                            <td>{{ $dessert->komposisi }}</td>

                            <td>
                                Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                            </td>

                            <td>{{ $dessert->kategori }}</td>

                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.desserts.edit', $dessert->id) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.desserts.destroy', $dessert->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus dessert ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada data dessert.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
```