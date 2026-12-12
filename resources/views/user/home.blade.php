@extends('layouts.app')

@section('title', 'Daftar Film - BioskopKu')

@section('content')
<div class="bg-dark text-white rounded-3 p-4 p-md-5 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-7">
            <h1 class="display-6 fw-bold mb-2">Sedang Tayang di BioskopKu</h1>
            <p class="text-white-50 mb-0">Pilih film favorit Anda, cek jadwal tayang dan kuota kursi, lalu pesan tiket dengan mudah.</p>
        </div>
        <div class="col-lg-5">
            <form action="{{ auth()->check() && auth()->user()->isUser() ? route('user.home') : route('home') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari judul atau genre film..." value="{{ $search }}">
                <button type="submit" class="btn btn-warning fw-semibold">Cari</button>
            </form>
        </div>
    </div>
</div>

@if ($search !== '')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <span class="text-muted">Hasil pencarian untuk: <strong>{{ $search }}</strong></span>
        <a href="{{ auth()->check() && auth()->user()->isUser() ? route('user.home') : route('home') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    </div>
@endif

<div class="row g-4">
    @forelse ($movies as $movie)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 overflow-hidden">
                @if ($movie->poster)
                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}" class="movie-poster w-100">
                @else
                    <div class="movie-poster w-100 d-flex flex-column align-items-center justify-content-center text-muted">
                        <i class="bi bi-film fs-1 mb-2"></i>
                        <span>Poster belum tersedia</span>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary">{{ $movie->genre }}</span>
                        <span class="badge bg-dark">{{ $movie->age_rating }}</span>
                    </div>
                    <h5 class="card-title mb-1">{{ $movie->title }}</h5>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-clock me-1"></i> {{ $movie->duration }} menit &bull;
                        {{ $movie->schedules_count }} jadwal tersedia
                    </p>
                    <p class="card-text text-muted small flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($movie->description, 110) }}
                    </p>
                    <a href="{{ route('movies.show', $movie) }}" class="btn btn-dark w-100 mt-2">
                        Lihat Detail &amp; Jadwal
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-camera-reels fs-1 d-block mb-2"></i>
                    Belum ada film yang sedang tayang saat ini.
                </div>
            </div>
        </div>
    @endforelse
</div>

@if ($movies->hasPages())
    <div class="mt-4">
        {{ $movies->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
