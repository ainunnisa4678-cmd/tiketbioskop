@extends('layouts.app')

@section('title', $movie->title.' - BioskopKu')

@section('content')
<div class="mb-3">
    <a href="{{ auth()->check() && auth()->user()->isUser() ? route('user.home') : route('home') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Film
    </a>
</div>

<div class="card mb-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-4 col-lg-3">
                @if ($movie->poster)
                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}" class="img-fluid rounded shadow-sm w-100">
                @else
                    <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-muted" style="height: 320px;">
                        <i class="bi bi-film fs-1 mb-2"></i>
                        <span>Tidak ada poster</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8 col-lg-9">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-primary">{{ $movie->genre }}</span>
                    <span class="badge bg-dark">{{ $movie->age_rating }}</span>
                    <span class="badge bg-info text-dark">{{ $movie->duration }} menit</span>
                    <span class="badge bg-{{ $movie->status === 'tayang' ? 'success' : 'secondary' }}">
                        {{ $movie->status === 'tayang' ? 'Sedang Tayang' : 'Tidak Tayang' }}
                    </span>
                </div>
                <h2 class="fw-bold mb-3">{{ $movie->title }}</h2>
                <h6 class="text-muted">Sinopsis</h6>
                <p class="mb-0">{{ $movie->description }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-calendar-week me-2"></i>Jadwal Tayang &amp; Harga Tiket</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Tayang</th>
                        <th>Studio</th>
                        <th>Harga Tiket</th>
                        <th>Sisa Kuota</th>
                        <th class="text-end">Pemesanan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movie->schedules as $schedule)
                        @php
                            $bookedSeats = (int) ($schedule->booked_seats ?? 0);
                            $remaining = max(0, $schedule->seat_quota - $bookedSeats);
                        @endphp
                        <tr>
                            <td>{{ $schedule->show_date->format('d M Y') }}</td>
                            <td>{{ substr($schedule->show_time, 0, 5) }} WIB</td>
                            <td>{{ $schedule->studio }}</td>
                            <td class="fw-semibold">Rp {{ number_format($schedule->ticket_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $remaining > 0 ? 'success' : 'danger' }}">
                                    {{ $remaining }} / {{ $schedule->seat_quota }} kursi
                                </span>
                            </td>
                            <td class="text-end">
                                @if ($movie->status !== 'tayang')
                                    <span class="text-muted small">Film tidak tayang</span>
                                @elseif ($remaining <= 0)
                                    <button type="button" class="btn btn-sm btn-secondary" disabled>Kuota Habis</button>
                                @elseif (! auth()->check())
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-warning fw-semibold">Login untuk Pesan</a>
                                @elseif (auth()->user()->isUser())
                                    <a href="{{ route('user.bookings.create', $schedule) }}" class="btn btn-sm btn-primary">Pesan Tiket</a>
                                @else
                                    <span class="text-muted small">Mode Admin</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal tayang tersedia untuk film ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
