@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow animate-in" style="border-radius: 18px;">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: var(--primary); border-radius: 16px;">
                        <i class="bi bi-person-plus-fill text-white fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Daftar Akun Baru</h3>
                    <p class="text-muted small">Bergabung dengan Lost & Found</p>
                </div>

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 text-secondary" style="border-radius: 10px 0 0 10px; background: var(--dark);"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control border-0 py-3 @error('name') is-invalid @enderror" placeholder="Nama lengkap" value="{{ old('name') }}" required style="border-radius: 0 10px 10px 0;">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 text-secondary" style="border-radius: 10px 0 0 10px; background: var(--dark);"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-0 py-3 @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required style="border-radius: 0 10px 10px 0;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 text-secondary" style="border-radius: 10px 0 0 10px; background: var(--dark);"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control border-0 py-3 @error('password') is-invalid @enderror" placeholder="••••••••" required style="border-radius: 0 10px 10px 0;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 text-secondary" style="border-radius: 10px 0 0 10px; background: var(--dark);"><i class="bi bi-key-fill"></i></span>
                            <input type="password" name="password_confirmation" class="form-control border-0 py-3" placeholder="••••••••" required style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius: 12px;">
                        Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

                <div class="mt-4 text-center pt-4" style="border-top: 1px solid var(--gray-200);">
                    <small class="text-muted d-block mb-2">Sudah punya akun?</small>
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold small" style="color: var(--primary);">Login di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
