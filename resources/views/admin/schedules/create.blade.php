@extends('layouts.app')

@section('title', 'Tambah Jadwal - Admin BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Tambah Jadwal Tayang</h2>
    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.schedules.store') }}" method="POST">
            @csrf
            @include('admin.schedules._form', ['schedule' => null])
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
