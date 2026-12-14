@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
        <h1 class="display-5 fw-bold">Warung Digital Bu Sari</h1>
        <p class="lead text-secondary">Masakan rumahan hangat setiap hari, bisa dipesan online.</p>
        <a href="{{ route('menu.index') }}" class="btn btn-danger btn-lg">Lihat Menu</a>
    </section>

    <div class="row g-3">
        @foreach (['Nasi Goreng', 'Mie Ayam', 'Es Teh', 'Soto Ayam', 'Bakso', 'Es Jeruk'] as $nama)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="p-4 bg-white border rounded-3 h-100">
                    <h5 class="mb-1">{{ $nama }}</h5>
                    <small class="text-body-secondary">Menu andalan hari ini</small>
                </div>
            </div>
        @endforeach
    </div>
@endsection