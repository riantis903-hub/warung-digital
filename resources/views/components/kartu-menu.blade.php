@props(['judul', 'harga', 'kategori', 'tersedia' => true, 'href' => '#'])

<div class="card h-100 shadow-sm">
    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <span class="badge text-bg-dark">{{ $kategori }}</span>
            <span class="badge text-bg-{{ $tersedia ? 'success' : 'secondary' }} float-end">
                {{ $tersedia ? 'Tersedia' : 'Habis' }}
            </span>
        </div>
        <h5 class="card-title">{{ $judul }}</h5>
        <p class="fw-semibold text-danger mb-2">
            Rp {{ number_format($harga, 0, ',', '.') }}
        </p>
        <p class="card-text text-body-secondary flex-grow-1">{{ $slot }}</p>
        <a href="{{ $href }}" class="btn btn-outline-danger mt-auto">Lihat Detail</a>
    </div>
</div>