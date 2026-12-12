@extends('layouts.app')

@section('title', 'Form Pemesanan Tiket - BioskopKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Form Pemesanan Tiket</h2>
            <a href="{{ route('movies.show', $schedule->movie) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-2">{{ $schedule->movie->title }}</h5>
                <div class="row g-2 text-muted small">
                    <div class="col-sm-6"><i class="bi bi-calendar-event me-1"></i> {{ $schedule->show_date->format('d M Y') }}</div>
                    <div class="col-sm-6"><i class="bi bi-clock me-1"></i> {{ substr($schedule->show_time, 0, 5) }} WIB</div>
                    <div class="col-sm-6"><i class="bi bi-door-open me-1"></i> {{ $schedule->studio }}</div>
                    <div class="col-sm-6"><i class="bi bi-people me-1"></i> Sisa kuota: <strong>{{ $remainingQuota }}</strong> kursi</div>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span>Harga per Tiket</span>
                    <strong class="fs-5 text-primary">Rp {{ number_format($schedule->ticket_price, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                @if ($remainingQuota <= 0)
                    <div class="alert alert-danger mb-0">
                        Maaf, kuota kursi untuk jadwal ini sudah habis.
                    </div>
                @else
                    <form action="{{ route('user.bookings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Jumlah Tiket</label>
                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                min="1"
                                max="{{ $remainingQuota }}"
                                value="{{ old('quantity', 1) }}"
                                class="form-control @error('quantity') is-invalid @enderror"
                                required
                            >
                            <div class="form-text">Maksimal {{ $remainingQuota }} tiket sesuai kuota tersedia.</div>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="p-3 bg-light rounded mb-4 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Estimasi Total Harga</span>
                            <span id="totalPricePreview" class="fs-4 fw-bold text-dark">
                                Rp {{ number_format($schedule->ticket_price * old('quantity', 1), 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Konfirmasi Pemesanan</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qtyInput = document.getElementById('quantity');
    const preview = document.getElementById('totalPricePreview');
    const ticketPrice = {{ (float) $schedule->ticket_price }};

    if (qtyInput && preview) {
        qtyInput.addEventListener('input', function () {
            const qty = Math.max(0, parseInt(this.value || '0', 10));
            const total = qty * ticketPrice;
            preview.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        });
    }
});
</script>
@endpush
