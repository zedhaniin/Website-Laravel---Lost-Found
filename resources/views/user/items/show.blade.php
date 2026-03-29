@extends('layouts.app')

@section('title', $item->title)

@section('content')
<div class="mb-4 animate-in">
    <a href="{{ url()->previous() }}" class="btn btn-sm me-2" style="background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 10px; padding: 8px 14px;">
        <i class="bi bi-arrow-left"></i>
    </a>
</div>

<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-8 animate-in animate-in-delay-1">
        <div class="card border-0">
            <!-- Image -->
            @if($item->image_path)
                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="card-img-top" style="max-height: 400px; object-fit: cover; border-radius: 14px 14px 0 0;">
            @else
                <div class="d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(135deg, #f1f3f5, #e5e7eb); border-radius: 14px 14px 0 0;">
                    <i class="bi bi-{{ $item->category->icon ?? 'tag' }}" style="font-size: 4rem; color: #adb5bd;"></i>
                </div>
            @endif

            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge px-3 py-2 {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }}" style="font-size: 0.8rem; border-radius: 8px;">
                        <i class="bi bi-{{ $item->type === 'lost' ? 'exclamation-triangle-fill' : 'box-seam-fill' }} me-1"></i>
                        {{ $item->type === 'lost' ? 'BARANG HILANG' : 'BARANG DITEMUKAN' }}
                    </span>
                    @if($item->status == 'active')
                        <span class="badge px-2 py-1" style="background: #EBF0FF; color: #4272FF; font-size: 0.75rem; border-radius: 6px;">Aktif</span>
                    @elseif($item->status == 'claimed')
                        <span class="badge px-2 py-1" style="background: #fef3c7; color: #92400e; font-size: 0.75rem; border-radius: 6px;">Diklaim</span>
                    @else
                        <span class="badge px-2 py-1" style="background: #d1fae5; color: #065f46; font-size: 0.75rem; border-radius: 6px;">Selesai</span>
                    @endif
                </div>

                <h2 class="fw-bold mb-3" style="letter-spacing: -0.5px;">{{ $item->title }}</h2>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-geo-alt"></i>
                            <span style="font-size: 0.9rem;">{{ $item->location }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-calendar3"></i>
                            <span style="font-size: 0.9rem;">{{ $item->date_occurred->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-{{ $item->category->icon ?? 'tag' }}"></i>
                            <span style="font-size: 0.9rem;">{{ $item->category->name ?? '-' }}</span>
                        </div>
                    </div>
                    @if($item->contact_info)
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-telephone"></i>
                            <span style="font-size: 0.9rem;">{{ $item->contact_info }}</span>
                        </div>
                    </div>
                    @endif
                </div>

                <h6 class="fw-bold mb-2">Deskripsi</h6>
                <p class="text-muted" style="line-height: 1.8; white-space: pre-line;">{{ $item->description }}</p>
            </div>
        </div>

        <!-- Claim Form -->
        @if($item->status === 'active' && $item->user_id !== Auth::id() && !$userHasClaimed)
        <div class="card border-0 mt-4 animate-in animate-in-delay-2">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-hand-index-thumb me-2" style="color: var(--primary);"></i>
                    Ini Barang Kamu?
                </h5>
                <p class="text-muted small mb-3">Jelaskan bukti bahwa barang ini milikmu. Deskripsi yang detail akan membantu proses verifikasi.</p>
                <form action="{{ route('user.items.claim', $item->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" placeholder="Contoh: Dompet saya warna hitam merk Gucci, di dalamnya ada KTP atas nama..., kartu pelajar nomor..., dan uang sekitar..." required style="resize: none;">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary px-4" style="border-radius: 10px;">
                        <i class="bi bi-send me-1"></i> Ajukan Klaim
                    </button>
                </form>
            </div>
        </div>
        @elseif($userHasClaimed)
        <div class="card border-0 mt-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                <h6 class="fw-bold mt-2">Klaim Sudah Diajukan</h6>
                <p class="text-muted small mb-0">Kamu sudah mengajukan klaim untuk barang ini. Tunggu verifikasi dari admin.</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4 animate-in animate-in-delay-2">
        <!-- Reporter Info -->
        <div class="card border-0 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Dilaporkan Oleh</h6>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary), var(--accent)); font-size: 1.1rem;">
                        {{ substr($item->user->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $item->user->name }}</div>
                        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Claims List (for item owner) -->
        @if($item->user_id === Auth::id() && $item->claims->count() > 0)
        <div class="card border-0">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-people me-1"></i> Klaim Masuk 
                    <span class="badge ms-1" style="background: var(--dark); color: var(--gray-500);">{{ $item->claims->count() }}</span>
                </h6>
                @foreach($item->claims as $claim)
                <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 28px; height: 28px; background: var(--primary); font-size: 0.65rem;">
                            {{ substr($claim->user->name, 0, 1) }}
                        </div>
                        <strong style="font-size: 0.85rem;">{{ $claim->user->name }}</strong>
                        @if($claim->status == 'pending')
                            <span class="badge" style="background: #FFF3E0; color: #E17055; font-size: 0.6rem;">Pending</span>
                        @elseif($claim->status == 'approved')
                            <span class="badge" style="background: #d1fae5; color: #065f46; font-size: 0.6rem;">Approved</span>
                        @else
                            <span class="badge" style="background: #fee2e2; color: #991b1b; font-size: 0.6rem;">Rejected</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-1" style="line-height: 1.5;">{{ $claim->message }}</p>
                    <small class="text-muted" style="font-size: 0.7rem;">{{ $claim->created_at->diffForHumans() }}</small>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
