@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    @include('partials.header-halaman', ['judul' => 'Hubungi Kami'])
    <p>WhatsApp: 0831-4742-8759</p>

    <button type="button" class="btn btn-outline-dark mt-2" data-bs-toggle="modal" data-bs-target="#modalSyarat">
        Syarat dan Ketentuan
    </button>

    <div class="modal fade" id="modalSyarat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Syarat dan Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Pemesanan dilayani setiap hari pukul 08.00 – 21.00 WIB. Pembayaran dilakukan saat pesanan diantar atau diambil di warung.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>console.log('Halaman kontak dimuat');</script>
@endpush