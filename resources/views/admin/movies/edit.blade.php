@extends('layouts.app')

@section('title', 'Edit Film - Admin BioskopKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Edit Film: {{ $movie->title }}</h2>
    <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.movies._form', ['movie' => $movie])
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Perbarui Film</button>
                <a href="{{ route('admin.movies.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
