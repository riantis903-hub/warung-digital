@extends('layouts.app')

@section('title', 'Pesan Online')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h3 mb-4">Form Pemesanan</h1>

        @include('partials.flash')

        <form action="{{ route('pesan.store') }}" method="POST" class="card card-body shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Pemesan</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                       class="form-control @error('nama') is-invalid @enderror" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="no_telepon" class="form-label">Nomor Telepon</label>
                <input type="tel" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}"
                       class="form-control @error('no_telepon') is-invalid @enderror"
                       placeholder="Contoh: 081234567890" required>
                @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Menu (bisa lebih dari 1)</label>
                <div class="border rounded p-3 @error('menu') border-danger @enderror">
                    @foreach ($daftarMenu as $m)
                        @php
                            $checked = in_array($m, old('menu', request('menu') ? [request('menu')] : []));
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="menu[]"
                                       value="{{ $m }}" id="menu_{{ $loop->index }}"
                                       @checked($checked)>
                                <label class="form-check-label" for="menu_{{ $loop->index }}">
                                    {{ $m }}
                                </label>
                            </div>
                            <input type="number" name="jumlah[{{ $m }}]"
                                   value="{{ old("jumlah.$m", 1) }}" min="1"
                                   class="form-control form-control-sm" style="width: 75px;">
                        </div>
                    @endforeach
                </div>
                @error('menu') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_pembayaran"
                        class="form-select @error('metode_pembayaran') is-invalid @enderror" required>
                    <option value="">-- Pilih metode pembayaran --</option>
                    <option value="Tunai (COD)" @selected(old('metode_pembayaran') == 'Tunai (COD)')>Tunai / Bayar di Tempat (COD)</option>
                    <option value="E-Wallet (DANA/OVO/GoPay)" @selected(old('metode_pembayaran') == 'E-Wallet (DANA/OVO/GoPay)')>E-Wallet (DANA / OVO / GoPay)</option>
                    <option value="QRIS" @selected(old('metode_pembayaran') == 'QRIS')>QRIS</option>
                    <option value="Transfer Bank" @selected(old('metode_pembayaran') == 'Transfer Bank')>Transfer Bank</option>
                </select>
                @error('metode_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
