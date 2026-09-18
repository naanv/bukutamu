@extends('layouts.app')

@section('content')
{{-- Banner Ucapan Imlek --}}
<div class="imlek-banner text-center p-4 mb-4 rounded-3 shadow-lg">
    <div class="d-flex align-items-center justify-content-center">
        <img src="https://cdn-icons-png.flaticon.com/512/3211/3211298.png" alt="Barong Sai" width="60" class="me-3">
        <div>
            <h1 class="display-6 fw-bold text-warning">🏮 Selamat Tahun Baru Imlek 2026 🏮</h1>
            <p class="text-warning-emphasis mb-0">Gong Xi Fa Cai! Semoga damai dan sejahtera menyertai kita semua</p>
        </div>
        <img src="https://cdn-icons-png.flaticon.com/512/3211/3211298.png" alt="Barong Sai" width="60" class="ms-3">
    </div>
</div>

<div class="row">
    {{-- Form Tulis Pesan (ditampilkan lebih dulu di mobile) --}}
    @auth
        @if(auth()->user()->role == 'tamu')
        <div class="col-md-4 order-md-2 mb-3 mb-md-0">
            <div class="card shadow border-danger">
                <div class="card-header bg-danger text-white fw-bold">
                    <i class="bi bi-pencil-square me-2"></i>Tulis Pesan
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('messages.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_tamu" class="form-label fw-semibold">
                                <i class="bi bi-person me-1"></i>Nama Anda
                            </label>
                            <input type="text" class="form-control border-danger" id="nama_tamu" name="nama_tamu" required>
                        </div>
                        <div class="mb-3">
                            <label for="pesan" class="form-label fw-semibold">
                                <i class="bi bi-chat me-1"></i>Pesan
                            </label>
                            <textarea class="form-control border-danger" id="pesan" name="pesan" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-send me-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endauth

    {{-- Daftar Pesan --}}
    <div class="col-md-8 order-md-1">
        <h2 class="text-danger-emphasis"><i class="bi bi-chat-dots-fill me-2"></i>Daftar Pesan</h2>
        @forelse($messages as $msg)
            <div class="card mb-3 shadow-sm border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger">
                        <i class="bi bi-person-circle me-2"></i>{{ $msg->nama_tamu }}
                    </h5>
                    <p class="card-text">{{ $msg->pesan }}</p>
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1"></i>{{ $msg->created_at->diffForHumans() }}
                    </small>
                </div>
            </div>
        @empty
            <div class="alert alert-warning">Belum ada pesan. Jadilah yang pertama!</div>
        @endforelse
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    /* Tema Imlek */
    .imlek-banner {
        background: linear-gradient(145deg, #c0392b 0%, #e74c3c 100%);
        border: 3px solid #f1c40f;
        position: relative;
        overflow: hidden;
    }
    .imlek-banner::before {
        content: "🏮🏮🏮";
        position: absolute;
        top: -10px;
        left: 0;
        width: 100%;
        font-size: 40px;
        opacity: 0.2;
        white-space: nowrap;
        animation: slide 20s linear infinite;
    }
    @keyframes slide {
        from { transform: translateX(-100%); }
        to { transform: translateX(100%); }
    }
    .text-warning-emphasis {
        color: #f39c12 !important;
        font-weight: 500;
    }
    .border-danger {
        border-color: #c0392b !important;
    }
    .card-header.bg-danger {
        background-color: #c0392b !important;
    }
    .btn-danger {
        background-color: #c0392b;
        border-color: #a93226;
    }
    .btn-danger:hover {
        background-color: #a93226;
        border-color: #922b21;
    }
</style>
@endpush