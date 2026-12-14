@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Daftar Menu</h1>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalInfo">
            Info Jam Buka
        </button>
    </div>

    <div class="row g-3 mb-5">
        @foreach ($daftarMenu as $m)
            <div class="col-12 col-md-6 col-lg-4">
                <x-kartu-menu
                    :judul="$m['nama']"
                    :harga="$m['harga']"
                    :kategori="$m['kategori']"
                    :tersedia="$m['tersedia']"
                    :href="route('menu.show', $m['id'])"
                >
                    {{ $m['deskripsi'] }}
                </x-kartu-menu>
            </div>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Menu</th>
                    <th>Status</th>
                    <th class="text-end">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarMenu as $m)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $m['nama'] }}</td>
                        <td>{{ $m['tersedia'] ? 'Tersedia' : 'Habis' }}</td>
                        <td class="text-end">Rp {{ number_format($m['harga'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="modalInfo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Jam Operasional</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Warung Digital buka setiap hari pukul 08.00 – 21.00 WIB.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection