@extends('layouts.app')

@section('title', 'Detail Jadwal - Admin BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Detail Jadwal Tayang</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-warning btn-sm">Edit Jadwal</a>
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Film:</strong> {{ $schedule->movie->title }}</div>
            <div class="col-md-4"><strong>Tanggal:</strong> {{ $schedule->show_date->format('d M Y') }}</div>
            <div class="col-md-4"><strong>Jam:</strong> {{ substr($schedule->show_time, 0, 5) }} WIB</div>
            <div class="col-md-4"><strong>Studio:</strong> {{ $schedule->studio }}</div>
            <div class="col-md-4"><strong>Harga Tiket:</strong> Rp {{ number_format($schedule->ticket_price, 0, ',', '.') }}</div>
            <div class="col-md-4"><strong>Sisa Kuota:</strong> {{ $schedule->remainingQuota() }} / {{ $schedule->seat_quota }} kursi</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Daftar Pemesanan pada Jadwal Ini</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pemesan</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedule->bookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_code }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->quantity }}</td>
                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($booking->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada pemesanan untuk jadwal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
