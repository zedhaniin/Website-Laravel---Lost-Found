@extends('layouts.app')

@section('title', 'Item Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 animate-in">
    <div>
        <h3 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Item Saya</h3>
        <p class="text-muted mb-0 small">Riwayat laporan barang hilang & ditemukan.</p>
    </div>
    <a href="{{ route('user.items.create') }}" class="btn btn-primary px-4" style="border-radius: 10px;">
        <i class="bi bi-plus-lg me-1"></i> Buat Laporan
    </a>
</div>

<div class="card border-0 animate-in animate-in-delay-1">
    <div class="card-body p-0">
        @if($items->isEmpty())
            <div class="p-5 text-center">
                <div class="mb-3" style="font-size: 3rem; opacity: 0.3;">📦</div>
                <h5 class="fw-bold text-dark">Belum ada item</h5>
                <p class="text-muted small">Kamu belum pernah melaporkan barang apapun.</p>
                <a href="{{ route('user.items.create') }}" class="btn btn-primary btn-sm mt-2 px-4" style="border-radius: 10px;">Lapor Sekarang</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 700px;">
                    <thead>
                        <tr class="text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            <th class="ps-4 py-3 fw-semibold border-0">No</th>
                            <th class="py-3 fw-semibold border-0">Tanggal</th>
                            <th class="py-3 fw-semibold border-0">Tipe</th>
                            <th class="py-3 fw-semibold border-0">Barang</th>
                            <th class="py-3 fw-semibold border-0">Kategori</th>
                            <th class="py-3 fw-semibold border-0">Foto</th>
                            <th class="py-3 pe-4 text-center fw-semibold border-0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr style="cursor: pointer;" onclick="window.location='{{ route('user.items.show', $item->id) }}'">
                                <td class="ps-4 fw-medium text-muted" style="font-size: 0.85rem;">{{ $loop->iteration }}</td>
                                <td>
                                    <span style="font-size: 0.9rem;">{{ $item->date_occurred->format('d M Y') }}</span>
                                </td>
                                <td>
                                    <span class="badge px-2 py-1 {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }}" style="font-size: 0.7rem; border-radius: 6px;">
                                        {{ $item->type === 'lost' ? 'HILANG' : 'DITEMUKAN' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold" style="font-size: 0.9rem;">{{ $item->title }}</div>
                                    <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-geo-alt me-1"></i>{{ $item->location }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <i class="bi bi-{{ $item->category->icon ?? 'tag' }} me-1"></i>
                                        {{ $item->category->name ?? '-' }}
                                    </small>
                                </td>
                                <td>
                                    @if($item->image_path)
                                        <img src="{{ asset('storage/' . $item->image_path) }}" 
                                             alt="Foto" 
                                             width="44" height="44" 
                                             class="object-fit-cover" 
                                             style="border-radius: 8px; border: 1.5px solid var(--gray-200);">
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->status == 'active')
                                        <span class="badge px-3 py-1" style="background: #EBF0FF; color: #4272FF; font-size: 0.7rem; border-radius: 20px;">AKTIF</span>
                                    @elseif($item->status == 'claimed')
                                        <span class="badge px-3 py-1" style="background: #fef3c7; color: #92400e; font-size: 0.7rem; border-radius: 20px;">DIKLAIM</span>
                                    @else
                                        <span class="badge px-3 py-1" style="background: #d1fae5; color: #065f46; font-size: 0.7rem; border-radius: 20px;">SELESAI</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
