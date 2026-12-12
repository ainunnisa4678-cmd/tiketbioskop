@extends('layouts.app')

@section('title', 'Data Film - Admin BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Data Film</h2>
        <p class="text-muted mb-0">Kelola daftar film yang tersedia di bioskop.</p>
    </div>
    <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Film
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Poster</th>
                        <th>Judul &amp; Genre</th>
                        <th>Durasi</th>
                        <th>Usia</th>
                        <th>Status</th>
                        <th>Jadwal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movies as $movie)
                        <tr>
                            <td>{{ $movies->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($movie->poster)
                                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}" class="rounded" style="width: 48px; height: 64px; object-fit: cover;">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $movie->title }}</div>
                                <small class="text-muted">{{ $movie->genre }}</small>
                            </td>
                            <td>{{ $movie->duration }} menit</td>
                            <td><span class="badge bg-dark">{{ $movie->age_rating }}</span></td>
                            <td>
                                <span class="badge bg-{{ $movie->status === 'tayang' ? 'success' : 'secondary' }}">
                                    {{ $movie->status === 'tayang' ? 'Tayang' : 'Tidak Tayang' }}
                                </span>
                            </td>
                            <td>{{ $movie->schedules_count }} jadwal</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.movies.show', $movie) }}" class="btn btn-outline-info">Detail</a>
                                    <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-outline-warning">Edit</a>
                                    <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus film ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data film.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($movies->hasPages())
        <div class="card-footer bg-white">
            {{ $movies->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
