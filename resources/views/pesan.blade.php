@extends('layouts.app')

@section('title', 'Pesan Online')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h3 mb-4">Form Pemesanan</h1>

        @include('partials.flash')

        <form action="{{ route('pesan.store') }}" method="POST" novalidate class="card card-body shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Pemesan</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                       class="form-control @error('nama') is-invalid @enderror">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="menu" class="form-label">Menu</label>
                    <select id="menu" name="menu" class="form-select @error('menu') is-invalid @enderror">
                        <option value="">-- Pilih menu --</option>
                        @foreach ($daftarMenu as $m)
                            <option value="{{ $m }}" @selected(old('menu', request('menu')) == $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                    @error('menu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="20"
                           class="form-control @error('jumlah') is-invalid @enderror">
                    @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="3"
                          class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan') }}</textarea>
                @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger w-100">Kirim Pesanan</button>
        </form>
    </div>
</div>
@endsection