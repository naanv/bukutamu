@extends('layouts.app')

@section('content')
<div class="row justify-content-center min-vh-100 align-items-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-danger text-white text-center py-4 border-0">
                <h4 class="mb-0">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </h4>
                <p class="mb-0 mt-2 small opacity-75">Silakan masuk ke akun Anda</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1 text-danger"></i>Email
                        </label>
                        <input type="email" class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="nama@email.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">
                            <i class="bi bi-lock me-1 text-danger"></i>Password
                        </label>
                        <input type="password" class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror" 
                               id="password" name="password" 
                               placeholder="••••••••" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-danger btn-lg rounded-3 py-3 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3 border-0">
                <p class="mb-0">Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-danger fw-bold text-decoration-none">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .min-vh-100 {
        min-height: 100vh;
    }
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 1rem;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(220, 53, 69, 0.2) !important; /* bayangan merah */
    }
    .card-header {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
        background: linear-gradient(145deg, #c0392b, #e74c3c) !important; /* gradien merah seperti navbar */
    }
    .form-control-lg {
        border-radius: 0.75rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-control-lg:focus {
        border-color: #e74c3c;
        box-shadow: 0 0 0 0.25rem rgba(231, 76, 60, 0.25);
    }
    .btn-lg {
        border-radius: 0.75rem;
        transition: all 0.3s ease;
    }
    .btn-danger {
        background: linear-gradient(145deg, #c0392b, #e74c3c);
        border: none;
    }
    .btn-danger:hover {
        background: linear-gradient(145deg, #a8231a, #c0392b);
        transform: scale(1.02);
        box-shadow: 0 0.5rem 1rem rgba(231, 76, 60, 0.3);
    }
    .text-danger {
        color: #e74c3c !important;
    }
    a.text-danger:hover {
        color: #c0392b !important;
    }
</style>
@endpush