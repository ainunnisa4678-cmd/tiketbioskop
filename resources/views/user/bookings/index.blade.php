@extends('layouts.app')

@section('title', 'Riwayat Pemesanan - BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Riwayat Pemesanan Saya</h2>
        <p class="text-muted mb-0">Daftar pemesanan tiket yang pernah Anda buat.</p>
    </div>
    <a href="{{ route('user.home') }}" class="btn btn-primary btn-sm">Pesan Tiket Lagi</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Film &amp; Jadwal</th>
                        <th>Waktu Pesan</th>
                        <th>Tiket</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $booking->schedule->movie->title }}</div>
                                <small class="text-muted">
                                    {{ $booking->schedule->show_date->format('d M Y') }} &bull;
                                    {{ substr($booking->schedule->show_time, 0, 5) }} &bull;
                                    {{ $booking->schedule->studio }}
                                </small>
                            </td>
                            <td>{{ $booking->booking_date->format('d M Y H:i') }}</td>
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
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('user.bookings.show', $booking) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                    @if ($booking->status === \App\Models\Booking::STATUS_MENUNGGU)
                                        <form action="{{ route('user.bookings.cancel', $booking) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan pemesanan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Anda belum memiliki riwayat pemesanan tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($bookings->hasPages())
        <div class="card-footer bg-white">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
