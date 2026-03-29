@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-4 animate-in">
    <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Admin Dashboard</h2>
    <p class="text-muted mb-0">Overview barang Lost & Found.</p>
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
                <div class="card border-0 h-100 hover-card" style="border-left: 4px solid var(--lost-color, #E17055) !important;">
                    <div class="card-body p-3">
                        <div class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Hilang</div>
                        <div class="fs-2 fw-bold" style="color: #E17055;">{{ $stats['lost'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 animate-in animate-in-delay-3">
                <div class="card border-0 h-100 hover-card" style="border-left: 4px solid var(--found-color, #00B894) !important;">
                    <div class="card-body p-3">
                        <div class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Ditemukan</div>
                        <div class="fs-2 fw-bold" style="color: #00B894;">{{ $stats['found'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 animate-in animate-in-delay-3">
                <div class="card border-0 h-100 hover-card" style="border-left: 4px solid #f59e0b !important;">
                    <div class="card-body p-3">
                        <div class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Klaim Pending</div>
                        <div class="fs-2 fw-bold" style="color: #f59e0b;">{{ $stats['pending_claims'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Items Table -->
        <div class="card border-0 mt-4 animate-in">
            <div class="card-header bg-transparent py-3 border-0 d-flex justify-content-between align-items-center" style="border-radius: 14px 14px 0 0; border-bottom: 1px solid var(--gray-200) !important;">
                <h6 class="fw-bold mb-0">Daftar Item</h6>
                @if($items->count() > 5)
                    <button id="toggleAllBtn" class="btn btn-sm fw-semibold" style="color: var(--primary); font-size: 0.8rem;">Lihat Semua</button>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                <th class="ps-4 py-3 fw-semibold border-0">Pelapor</th>
                                <th class="py-3 fw-semibold border-0">Tipe</th>
                                <th class="py-3 fw-semibold border-0">Barang</th>
                                <th class="py-3 fw-semibold border-0">Kategori</th>
                                <th class="py-3 fw-semibold border-0">Status</th>
                                <th class="text-end pe-4 py-3 fw-semibold border-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items->take(5) as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold text-white" style="width: 34px; height: 34px; background: var(--primary); font-size: 0.8rem;">
                                                {{ substr($item->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <span class="d-block fw-semibold" style="font-size: 0.9rem;">{{ $item->user->name }}</span>
                                                <small class="text-muted" style="font-size: 0.7rem;">{{ $item->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge px-2 py-1 {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }}" style="font-size: 0.7rem; border-radius: 6px;">
                                            {{ $item->type === 'lost' ? 'HILANG' : 'DITEMUKAN' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold" style="font-size: 0.9rem;">{{ $item->title }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-geo-alt me-1"></i>{{ Str::limit($item->location, 20) }}</small>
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
                                        <div class="dropdown">
                                            <button class="btn btn-sm border-0" data-bs-toggle="dropdown" style="width: 32px; height: 32px; border-radius: 8px; background: var(--gray-50); padding: 0;">
                                                <i class="bi bi-three-dots"></i>
                                            </button>
                                            <ul class="dropdown-menu border shadow-sm" style="border-radius: 12px; border-color: var(--gray-200) !important;">
                                                <li><h6 class="dropdown-header small">Update Status</h6></li>
                                                <li>
                                                    <form action="{{ route('admin.items.update', $item->id) }}" method="POST">@csrf @method('PATCH') <input type="hidden" name="status" value="active"> <button class="dropdown-item small"><i class="bi bi-circle text-primary me-1"></i> Aktif</button></form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.items.update', $item->id) }}" method="POST">@csrf @method('PATCH') <input type="hidden" name="status" value="claimed"> <button class="dropdown-item small"><i class="bi bi-check-circle text-warning me-1"></i> Diklaim</button></form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.items.update', $item->id) }}" method="POST">@csrf @method('PATCH') <input type="hidden" name="status" value="closed"> <button class="dropdown-item small"><i class="bi bi-check-circle-fill text-success me-1"></i> Selesai</button></form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">@csrf @method('DELETE') <button class="dropdown-item small text-danger"><i class="bi bi-trash me-1"></i> Hapus Item</button></form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data.</td></tr>
                            @endforelse

                            @if($items->count() > 5)
                                @foreach($items->skip(5) as $item)
                                    <tr class="extra-item-row" style="display: none;">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold text-white" style="width: 34px; height: 34px; background: var(--primary); font-size: 0.8rem;">
                                                    {{ substr($item->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <span class="d-block fw-semibold" style="font-size: 0.9rem;">{{ $item->user->name }}</span>
                                                    <small class="text-muted" style="font-size: 0.7rem;">{{ $item->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge px-2 py-1 {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }}" style="font-size: 0.7rem; border-radius: 6px;">
                                                {{ $item->type === 'lost' ? 'HILANG' : 'DITEMUKAN' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold" style="font-size: 0.9rem;">{{ $item->title }}</div>
                                            <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-geo-alt me-1"></i>{{ Str::limit($item->location, 20) }}</small>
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
                                            <div class="dropdown">
                                                <button class="btn btn-sm border-0" data-bs-toggle="dropdown" style="width: 32px; height: 32px; border-radius: 8px; background: var(--gray-50); padding: 0;">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu border shadow-sm" style="border-radius: 12px; border-color: var(--gray-200) !important;">
                                                    <li><h6 class="dropdown-header small">Update Status</h6></li>
                                                    <li>
                                                        <form action="{{ route('admin.items.update', $item->id) }}" method="POST">@csrf @method('PATCH') <input type="hidden" name="status" value="active"> <button class="dropdown-item small"><i class="bi bi-circle text-primary me-1"></i> Aktif</button></form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('admin.items.update', $item->id) }}" method="POST">@csrf @method('PATCH') <input type="hidden" name="status" value="claimed"> <button class="dropdown-item small"><i class="bi bi-check-circle text-warning me-1"></i> Diklaim</button></form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('admin.items.update', $item->id) }}" method="POST">@csrf @method('PATCH') <input type="hidden" name="status" value="closed"> <button class="dropdown-item small"><i class="bi bi-check-circle-fill text-success me-1"></i> Selesai</button></form>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">@csrf @method('DELETE') <button class="dropdown-item small text-danger"><i class="bi bi-trash me-1"></i> Hapus Item</button></form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Chart -->
        <div class="card border-0 mb-4 animate-in animate-in-delay-2">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">Distribusi Item</h6>
                <canvas id="statusChart"></canvas>
                <div class="mt-4 text-center">
                    <p class="text-muted" style="font-size: 0.8rem;">Perbandingan barang hilang vs ditemukan.</p>
                </div>
            </div>
        </div>

        <!-- Pending Claims -->
        @if($pendingClaims->count() > 0)
        <div class="card border-0 animate-in animate-in-delay-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-bell-fill text-warning me-1"></i> Klaim Pending
                    <span class="badge bg-warning text-dark ms-1">{{ $pendingClaims->count() }}</span>
                </h6>
                @foreach($pendingClaims as $claim)
                <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 28px; height: 28px; background: var(--primary); font-size: 0.65rem;">
                            {{ substr($claim->user->name, 0, 1) }}
                        </div>
                        <div>
                            <strong style="font-size: 0.8rem;">{{ $claim->user->name }}</strong>
                            <span class="text-muted d-block" style="font-size: 0.7rem;">mengklaim: <strong>{{ $claim->item->title }}</strong></span>
                        </div>
                    </div>
                    <p class="text-muted small mb-2" style="font-size: 0.8rem; line-height: 1.4;">{{ Str::limit($claim->message, 80) }}</p>
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.claims.approve', $claim->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm px-3 py-1 fw-semibold" style="background: #d1fae5; color: #065f46; border-radius: 8px; font-size: 0.75rem; border: none;">
                                <i class="bi bi-check-lg me-1"></i> Approve
                            </button>
                        </form>
                        <form action="{{ route('admin.claims.reject', $claim->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm px-3 py-1 fw-semibold" style="background: #fee2e2; color: #991b1b; border-radius: 8px; font-size: 0.75rem; border: none;">
                                <i class="bi bi-x-lg me-1"></i> Reject
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    // Toggle Extra Items
    const toggleBtn = document.getElementById('toggleAllBtn');
    const extraRows = document.querySelectorAll('.extra-item-row');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const isHidden = extraRows[0].style.display === 'none';
            
            extraRows.forEach(row => {
                row.style.display = isHidden ? 'table-row' : 'none';
            });

            this.textContent = isHidden ? 'Tampilkan Sedikit' : 'Lihat Semua';
        });
    }

    const ctx = document.getElementById('statusChart');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Hilang', 'Ditemukan', 'Selesai'],
            datasets: [{
                data: [
                    {{ $stats['lost'] }},
                    {{ $stats['found'] }},
                    {{ $stats['closed'] }}
                ],
                backgroundColor: ['#FF5252', '#00E676', '#3D5AFE'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            cutout: '72%',
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        padding: 16,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { family: 'Inter', size: 12 }
                    }
                }
            }
        }
    });
</script>
@endsection
