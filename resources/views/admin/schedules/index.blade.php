@extends('layouts.app')

@section('title', 'Jadwal Tayang - Admin BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Data Jadwal Tayang</h2>
        <p class="text-muted mb-0">Kelola jadwal penayangan film, studio, harga tiket, dan kuota kursi.</p>
    </div>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Film</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Studio</th>
                        <th>Harga Tiket</th>
                        <th>Kuota</th>
                        <th>Pemesanan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>{{ $schedules->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $schedule->movie->title }}</td>
                            <td>
                                <div>{{ $schedule->show_date->format('d M Y') }}</div>
                                <small class="text-muted">{{ substr($schedule->show_time, 0, 5) }} WIB</small>
                            </td>
                            <td>{{ $schedule->studio }}</td>
                            <td>Rp {{ number_format($schedule->ticket_price, 0, ',', '.') }}</td>
                            <td>{{ $schedule->seat_quota }} kursi</td>
                            <td>{{ $schedule->bookings_count }} transaksi</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.schedules.show', $schedule) }}" class="btn btn-outline-info">Detail</a>
                                    <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-outline-warning">Edit</a>
                                    <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada jadwal tayang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($schedules->hasPages())
        <div class="card-footer bg-white">
            {{ $schedules->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
