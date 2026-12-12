@extends('layouts.app')

@section('title', 'Detail Pemesanan - BioskopKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Detail Pemesanan</h2>
            <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Riwayat</a>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold">{{ $booking->booking_code }}</span>
                @php
                    $badge = match ($booking->status) {
                        'dikonfirmasi' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'warning text-dark',
                    };
                @endphp
                <span class="badge bg-{{ $badge }}">{{ ucfirst($booking->status) }}</span>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Nama Pemesan</dt>
                    <dd class="col-sm-8">{{ $booking->user->name }}</dd>

                    <dt class="col-sm-4 text-muted">Judul Film</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $booking->schedule->movie->title }}</dd>

                    <dt class="col-sm-4 text-muted">Jadwal Tayang</dt>
                    <dd class="col-sm-8">
                        {{ $booking->schedule->show_date->format('d M Y') }} &bull;
                        {{ substr($booking->schedule->show_time, 0, 5) }} WIB
                    </dd>

                    <dt class="col-sm-4 text-muted">Studio</dt>
                    <dd class="col-sm-8">{{ $booking->schedule->studio }}</dd>

                    <dt class="col-sm-4 text-muted">Tanggal Pemesanan</dt>
                    <dd class="col-sm-8">{{ $booking->booking_date->format('d M Y H:i') }}</dd>

                    <dt class="col-sm-4 text-muted">Jumlah Tiket</dt>
                    <dd class="col-sm-8">{{ $booking->quantity }} tiket</dd>

                    <dt class="col-sm-4 text-muted">Total Harga</dt>
                    <dd class="col-sm-8 fw-bold fs-5 text-primary">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </dd>
                </dl>
            </div>
            @if ($booking->status === \App\Models\Booking::STATUS_MENUNGGU)
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <form action="{{ route('user.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-danger">Batalkan Pemesanan</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
