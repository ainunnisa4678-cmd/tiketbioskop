@extends('layouts.app')

@section('title', 'Data Pemesanan - Admin BioskopKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="mb-1">Data Pemesanan Tiket</h2>
        <p class="text-muted mb-0">Kelola seluruh transaksi pemesanan tiket dan perbarui statusnya.</p>
    </div>

    <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Booking::STATUSES as $status)
                <option value="{{ $status }}" {{ $statusFilter === $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pemesan</th>
                        <th>Film &amp; Jadwal</th>
                        <th>Waktu Pesan</th>
                        <th>Tiket</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-end">Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code }}</td>
                            <td>
                                <div>{{ $booking->user->name }}</div>
                                <small class="text-muted">{{ $booking->user->email }}</small>
                            </td>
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
                                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="d-inline-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width: auto;">
                                        @foreach (\App\Models\Booking::STATUSES as $status)
                                            <option value="{{ $status }}" {{ $booking->status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data pemesanan.</td>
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
