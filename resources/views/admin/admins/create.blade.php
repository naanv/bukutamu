@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header text-white text-center py-4 border-0" style="background: linear-gradient(145deg, #c0392b, #e74c3c);">
                <h4 class="mb-0">
                    <i class="bi bi-shield-lock me-2"></i>Tambah Admin Baru
                </h4>
                <p class="mb-0 mt-2 small opacity-75">Buat akun admin baru</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.admins.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            <i class="bi bi-person me-1 text-danger"></i>Nama Lengkap
                        </label>
                        <input type="text" class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Masukkan nama lengkap" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1 text-danger"></i>Email
                        </label>
                        <input type="email" class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="admin@example.com" required>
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
                        <small class="text-muted">Minimal 6 karakter.</small>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger btn-lg rounded-3 py-3 fw-semibold" style="background: linear-gradient(145deg, #c0392b, #e74c3c); border: none;">
                            <i class="bi bi-shield-check me-2"></i>Tambah Admin
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-lg rounded-3 py-3">
                            <i class="bi bi-arrow-left me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection