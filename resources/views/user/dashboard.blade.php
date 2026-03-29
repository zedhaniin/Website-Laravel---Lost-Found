@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 animate-in">
    <div>
        <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Halo, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-muted mb-0">Pantau barang hilang & temuanmu di sini.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('user.items.create') }}" class="btn btn-primary px-4 shadow-sm" style="border-radius: 10px;">
            <i class="bi bi-plus-lg me-1"></i> Buat Laporan
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Stats Cards -->
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-3 col-6 animate-in animate-in-delay-1">
                <div class="card border-0 h-100 hover-card" style="border-left: 4px solid var(--primary) !important;">
                    <div class="card-body p-3">
                        <div class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Total Item</div>
                        <div class="fs-2 fw-bold" style="color: var(--primary);">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 animate-in animate-in-delay-2">
                <div class="card border-0 h-100 hover-card" style="border-left: 4px solid var(--accent) !important;">
                    <div class="card-body p-3">
                        <div class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Aktif</div>
                        <div class="fs-2 fw-bold" style="color: var(--accent);">{{ $stats['active'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 animate-in animate-in-delay-3">
                <div class="card border-0 h-100 hover-card" style="border-left: 4px solid #f59e0b !important;">
                    <div class="card-body p-3">
                        <div class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Diklaim</div>
                        <div class="fs-2 fw-bold" style="color: #f59e0b;">{{ $stats['claimed'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 animate-in animate-in-delay-3">
                <div class="card border-0 h-100 hover-card" style="border-left: 4px solid #10b981 !important;">
                    <div class="card-body p-3">
                        <div class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Selesai</div>
                        <div class="fs-2 fw-bold" style="color: #10b981;">{{ $stats['closed'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Table -->
        <div class="card border-0 mt-4 animate-in">
            <div class="card-header bg-transparent py-3 border-0 d-flex justify-content-between align-items-center" style="border-radius: 14px 14px 0 0; border-bottom: 1px solid var(--gray-200) !important;">
                <h6 class="fw-bold mb-0">Item Terbaru</h6>
                <a href="{{ route('user.items.index') }}" class="btn btn-sm fw-semibold" style="color: var(--primary); font-size: 0.8rem;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                <th class="ps-4 py-3 fw-semibold border-0">Barang</th>
                                <th class="py-3 fw-semibold border-0">Tipe</th>
                                <th class="py-3 fw-semibold border-0">Kategori</th>
                                <th class="py-3 fw-semibold border-0">Status</th>
                                <th class="text-end pe-4 py-3 fw-semibold border-0">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentItems as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold" style="font-size: 0.9rem;">{{ $item->title }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;">{{ Str::limit($item->description, 30) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge px-2 py-1 {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }}" style="font-size: 0.7rem; border-radius: 6px;">
                                            {{ $item->type === 'lost' ? 'HILANG' : 'DITEMUKAN' }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="bi bi-{{ $item->category->icon ?? 'tag' }} me-1"></i>
                                            {{ $item->category->name ?? '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($item->status == 'active')
                                            <span class="badge px-2 py-1" style="background: var(--primary-light); color: var(--primary); font-size: 0.7rem; border-radius: 6px;">Aktif</span>
                                        @elseif($item->status == 'claimed')
                                            <span class="badge px-2 py-1" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; font-size: 0.7rem; border-radius: 6px;">Diklaim</span>
                                        @else
                                            <span class="badge px-2 py-1" style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-size: 0.7rem; border-radius: 6px;">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end">
                                        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada item.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Chart -->
        <div class="card border-0 animate-in animate-in-delay-2 mb-4">
            <div class="card-body p-4 text-center">
                <h6 class="fw-bold mb-4">Statistik Item</h6>
                <div style="max-width: 180px; margin: 0 auto;">
                    <canvas id="userStatusChart"></canvas>
                </div>
                <div class="mt-4 text-start">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted"><span style="display: inline-block; width: 8px; height: 8px; background: var(--primary); border-radius: 50%; margin-right: 6px;"></span>Aktif</span>
                        <span class="fw-bold">{{ $stats['active'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted"><span style="display: inline-block; width: 8px; height: 8px; background: #f59e0b; border-radius: 50%; margin-right: 6px;"></span>Diklaim</span>
                        <span class="fw-bold">{{ $stats['claimed'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted"><span style="display: inline-block; width: 8px; height: 8px; background: #10b981; border-radius: 50%; margin-right: 6px;"></span>Selesai</span>
                        <span class="fw-bold">{{ $stats['closed'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Claims Notification -->
        @if($pendingClaims->count() > 0)
        <div class="card border-0 animate-in animate-in-delay-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-bell text-warning me-2"></i>Klaim Masuk</h6>
                @foreach($pendingClaims as $claim)
                <div class="d-flex align-items-start gap-3 mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 32px; height: 32px; min-width: 32px; background: var(--primary); font-size: 0.75rem;">
                        {{ substr($claim->user->name, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size: 0.85rem;"><strong>{{ $claim->user->name }}</strong> mengklaim <strong>{{ $claim->item->title }}</strong></div>
                        <small class="text-muted">{{ $claim->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    const ctx = document.getElementById('userStatusChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Aktif', 'Diklaim', 'Selesai'],
                datasets: [{
                    data: [
                        {{ $stats['active'] }},
                        {{ $stats['claimed'] }},
                        {{ $stats['closed'] }}
                    ],
                    backgroundColor: ['#3D5AFE', '#f59e0b', '#10b981'],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                cutout: '75%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
</script>
@endsection
