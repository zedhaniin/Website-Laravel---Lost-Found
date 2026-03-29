@extends('layouts.app')

@section('title', 'Feed Barang')

@section('content')
<div class="mb-4 animate-in">
    <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Feed Lost & Found</h2>
    <p class="text-muted mb-0">Cari barangmu atau bantu orang lain menemukan miliknya.</p>
</div>

<!-- Filters -->
<div class="card border-0 mb-4 animate-in animate-in-delay-1">
    <div class="card-body p-3">
        <form action="{{ route('user.feed') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text border-0" style="background: var(--dark);"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-0" placeholder="Cari barang..." value="{{ request('search') }}" style="border-radius: 0 10px 10px 0; background: var(--dark);">
                </div>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select border-0" style="background: var(--dark);">
                    <option value="">Semua Tipe</option>
                    <option value="lost" {{ request('type') == 'lost' ? 'selected' : '' }}>🔴 Barang Hilang</option>
                    <option value="found" {{ request('type') == 'found' ? 'selected' : '' }}>🟢 Barang Ditemukan</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select border-0" style="background: var(--dark);">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100" style="border-radius: 10px;">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Quick Type Tabs -->
<div class="d-flex gap-2 mb-4 animate-in animate-in-delay-2">
    <a href="{{ route('user.feed') }}" class="btn btn-sm px-3 {{ !request('type') ? 'btn-dark' : 'btn-outline-secondary' }}" style="border-radius: 20px; font-size: 0.8rem;">
        Semua <span class="badge ms-1" style="background: var(--dark); color: var(--gray-500);">{{ $items->count() }}</span>
    </a>
    <a href="{{ route('user.feed', ['type' => 'lost'] + request()->except('type')) }}" class="btn btn-sm px-3 {{ request('type') == 'lost' ? 'btn-dark' : 'btn-outline-secondary' }}" style="border-radius: 20px; font-size: 0.8rem;">
        🔴 Hilang
    </a>
    <a href="{{ route('user.feed', ['type' => 'found'] + request()->except('type')) }}" class="btn btn-sm px-3 {{ request('type') == 'found' ? 'btn-dark' : 'btn-outline-secondary' }}" style="border-radius: 20px; font-size: 0.8rem;">
        🟢 Ditemukan
    </a>
</div>

<!-- Items Grid -->
@if($items->isEmpty())
    <div class="card border-0">
        <div class="card-body text-center py-5">
            <div class="mb-3" style="font-size: 3rem; opacity: 0.3;">🔍</div>
            <h5 class="fw-bold">Tidak ada barang</h5>
            <p class="text-muted small">Belum ada laporan barang yang sesuai filter.</p>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach($items as $item)
        <div class="col-md-6 col-lg-4 animate-in" style="animation-delay: {{ ($loop->index % 6) * 0.05 }}s;">
            <a href="{{ route('user.items.show', $item->id) }}" class="text-decoration-none">
                <div class="card border-0 h-100 hover-card" style="overflow: hidden;">
                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" style="width: 100%; height: 180px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center" style="height: 180px; background: #111;">
                            <i class="bi bi-{{ $item->category->icon ?? 'tag' }}" style="font-size: 3rem; color: #555;"></i>
                        </div>
                    @endif
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge px-2 py-1 {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }}" style="font-size: 0.65rem; border-radius: 6px;">
                                <i class="bi bi-{{ $item->type === 'lost' ? 'exclamation-triangle' : 'box-seam' }} me-1"></i>
                                {{ $item->type === 'lost' ? 'HILANG' : 'DITEMUKAN' }}
                            </span>
                            <small class="text-muted" style="font-size: 0.75rem;">{{ $item->date_occurred->diffForHumans() }}</small>
                        </div>
                        <h6 class="fw-bold mb-1" style="font-size: 1rem;">{{ $item->title }}</h6>
                        <p class="text-muted mb-2" style="font-size: 0.8rem; line-height: 1.4;">{{ Str::limit($item->description, 70) }}</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-1">
                                <i class="bi bi-geo-alt text-muted" style="font-size: 0.75rem;"></i>
                                <small class="text-muted">{{ Str::limit($item->location, 25) }}</small>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <i class="bi bi-{{ $item->category->icon ?? 'tag' }} text-muted" style="font-size: 0.75rem;"></i>
                                <small class="text-muted">{{ $item->category->name ?? '' }}</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3" style="border-top: 1px solid var(--gray-200);">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 24px; height: 24px; background: var(--primary); font-size: 0.6rem;">
                                    {{ substr($item->user->name, 0, 1) }}
                                </div>
                                <small class="text-muted" style="font-size: 0.75rem;">{{ $item->user->name }}</small>
                            </div>
                            @if($item->status == 'active')
                                <span class="badge px-2 py-1" style="background: var(--primary-light, rgba(61,90,254,0.15)); color: var(--primary); font-size: 0.6rem; border-radius: 6px;">Aktif</span>
                            @elseif($item->status == 'claimed')
                                <span class="badge px-2 py-1" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; font-size: 0.6rem; border-radius: 6px;">Diklaim</span>
                            @else
                                <span class="badge px-2 py-1" style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-size: 0.6rem; border-radius: 6px;">Selesai</span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
@endif
@endsection
