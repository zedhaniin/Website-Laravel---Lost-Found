@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow animate-in" style="border-radius: 18px;">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: var(--primary); border-radius: 16px;">
                        <i class="bi bi-radar text-white fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Selamat Datang</h3>
                    <p class="text-muted small">Login ke Lost & Found</p>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 text-secondary" style="border-radius: 10px 0 0 10px; background: var(--dark);"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-0 py-3" placeholder="nama@email.com" required style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 text-secondary" style="border-radius: 10px 0 0 10px; background: var(--dark);"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control border-0 py-3" placeholder="••••••••" required style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius: 12px;">
                        Login <i class="bi bi-arrow-right ms-1"></i>
                    </button>

                    <div class="text-center my-3">
                        <span class="text-muted small">atau</span>
                    </div>

                    <a href="{{ route('auth.google') }}" class="btn w-100 py-3 fw-semibold d-flex align-items-center justify-content-center gap-2" style="background: var(--dark); border: 1.5px solid var(--gray-200); border-radius: 12px; color: var(--white);">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" style="width: 18px; height: 18px;">
                        Login dengan Google
                    </a>
                </form>

                <div class="mt-4 text-center pt-4" style="border-top: 1px solid var(--gray-200);">
                    <p class="small text-muted mb-2">Belum punya akun?</p>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 fw-bold" style="border-radius: 12px;">Daftar Akun Baru</a>
                    <a href="{{ url('/') }}" class="d-block mt-3 text-decoration-none text-muted small fw-medium">← Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
