@extends('layouts.app')

@section('title', 'Login - BioskopKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Login Akun</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark">Masuk</button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-white text-center py-3">
                <span class="text-muted small">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="small fw-semibold">Daftar di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
