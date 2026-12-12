@extends('layouts.app')

@section('title', 'Dashboard Admin - BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Dashboard Admin</h2>
        <p class="text-muted mb-0">Ringkasan data film, jadwal tayang, dan pemesanan tiket.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.movies.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Film
        </a>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-calendar-plus me-1"></i> Tambah Jadwal
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-start border-primary border-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Film</div>
                        <div class="fs-2 fw-bold">{{ $totalMovies }}</div>
                        <div class="small text-success">{{ $activeMovies }} sedang tayang</div>
                    </div>
                    <i class="bi bi-film fs-1 text-primary opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Jadwal Tayang</div>
                        <div class="fs-2 fw-bold">{{ $totalSchedules }}</div>
                        <div class="small text-muted">Seluruh studio</div>
                    </div>
                    <i class="bi bi-calendar-event fs-1 text-success opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-start border-warning border-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Pemesanan</div>
                        <div class="fs-2 fw-bold">{{ $totalBookings }}</div>
                        <div class="small text-muted">
                            {{ $pendingBookings }} menunggu &bull; {{ $confirmedBookings }} dikonfirmasi
                        </div>
                    </div>
                    <i class="bi bi-ticket-perforated fs-1 text-warning opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0">Pemesanan Terbaru</h5>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pemesan</th>
                        <th>Film &amp; Jadwal</th>
                        <th>Tiket</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>
                                <div>{{ $booking->schedule->movie->title }}</div>
                                <small class="text-muted">
                                    {{ $booking->schedule->show_date->format('d M Y') }} {{ substr($booking->schedule->show_time, 0, 5) }} ({{ $booking->schedule->studio }})
                                </small>
                            </td>
                            <td>{{ $booking->quantity }}</td>
                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badge = match ($booking->status) {
                                        'dikonfirmasi' => 'success',
                                        'dibatalkan' => 'danger',
                                        default => 'warning text-dark',
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge }}">{{ ucfirst($booking->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
