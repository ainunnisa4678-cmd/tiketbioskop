@extends('layouts.app')

@section('title', 'Detail Film - Admin BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Detail Film</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-warning btn-sm">Edit Film</a>
        <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-3">
                @if ($movie->poster)
                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}" class="img-fluid rounded">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="height: 260px;">
                        Tidak ada poster
                    </div>
                @endif
            </div>
            <div class="col-md-9">
                <h3>{{ $movie->title }}</h3>
                <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="badge bg-primary">{{ $movie->genre }}</span>
                    <span class="badge bg-dark">{{ $movie->age_rating }}</span>
                    <span class="badge bg-info text-dark">{{ $movie->duration }} menit</span>
                    <span class="badge bg-{{ $movie->status === 'tayang' ? 'success' : 'secondary' }}">
                        {{ $movie->status === 'tayang' ? 'Tayang' : 'Tidak Tayang' }}
                    </span>
                </div>
                <p class="mb-0">{{ $movie->description }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0">Jadwal Tayang Film Ini</h5>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary btn-sm">Tambah Jadwal</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Studio</th>
                        <th>Harga Tiket</th>
                        <th>Kuota Kursi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movie->schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->show_date->format('d M Y') }}</td>
                            <td>{{ substr($schedule->show_time, 0, 5) }}</td>
                            <td>{{ $schedule->studio }}</td>
                            <td>Rp {{ number_format($schedule->ticket_price, 0, ',', '.') }}</td>
                            <td>{{ $schedule->seat_quota }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada jadwal tayang untuk film ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
