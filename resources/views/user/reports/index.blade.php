@extends('layouts.app')

@section('title', 'Laporan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 animate-in">
    <div>
        <h3 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Laporan Saya</h3>
        <p class="text-muted mb-0 small">Riwayat laporan kerusakan yang kamu ajukan.</p>
    </div>
    <a href="{{ route('user.reports.create') }}" class="btn btn-primary px-4" style="border-radius: 10px;">
        <i class="bi bi-plus-lg me-1"></i> Buat Laporan
    </a>
</div>

<div class="card border-0 animate-in animate-in-delay-1">
    <div class="card-body p-0">
        @if($reports->isEmpty())
            <div class="p-5 text-center">
                <div class="mb-3" style="font-size: 3rem; opacity: 0.3;">📂</div>
                <h5 class="fw-bold text-dark">Belum ada laporan</h5>
                <p class="text-muted small">Kamu belum pernah melaporkan kerusakan apapun.</p>
                <a href="{{ route('user.reports.create') }}" class="btn btn-primary btn-sm mt-2 px-4" style="border-radius: 10px;">Buat Laporan Sekarang</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
                    <thead>
                        <tr class="text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            <th class="ps-4 py-3 fw-semibold border-0">No</th>
                            <th class="py-3 fw-semibold border-0">Tanggal</th>
                            <th class="py-3 fw-semibold border-0">Ruangan</th>
                            <th class="py-3 fw-semibold border-0">Deskripsi</th>
                            <th class="py-3 fw-semibold border-0">Prioritas</th>
                            <th class="py-3 fw-semibold border-0">Foto</th>
                            <th class="py-3 pe-4 text-center fw-semibold border-0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                            <tr>
                                <td class="ps-4 fw-medium text-muted" style="font-size: 0.85rem;">{{ $loop->iteration }}</td>
                                <td>
                                    <span style="font-size: 0.9rem;">{{ $report->created_at->format('d M Y') }}</span>
                                    <br><small class="text-muted">{{ $report->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold" style="font-size: 0.9rem;">{{ $report->room->name ?? 'N/A' }}</div>
                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $report->location }}</small>
                                </td>
                                <td class="text-muted" style="font-size: 0.85rem;">{{ Str::limit($report->description, 50) }}</td>
                                <td>
                                    @php
                                        $pStyles = [
                                            'low' => ['bg' => '#d1fae5', 'text' => '#065f46'],
                                            'medium' => ['bg' => '#fef3c7', 'text' => '#92400e'],
                                            'high' => ['bg' => '#fee2e2', 'text' => '#991b1b']
                                        ][$report->priority];
                                    @endphp
                                    <span class="badge px-2 py-1" style="background: {{ $pStyles['bg'] }}; color: {{ $pStyles['text'] }}; font-size: 0.7rem; font-weight: 600; border-radius: 6px;">
                                        {{ strtoupper($report->priority) }}
                                    </span>
                                </td>
                                <td>
                                    @if($report->image_path)
                                        <a href="{{ asset('storage/' . $report->image_path) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $report->image_path) }}" 
                                                 alt="Bukti" 
                                                 width="44" height="44" 
                                                 class="object-fit-cover" 
                                                 style="border-radius: 8px; border: 1.5px solid var(--gray-200);">
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($report->status == 'pending')
                                        <span class="badge px-3 py-1" style="background: #f3f4f6; color: #6b7280; font-size: 0.7rem; border-radius: 20px;">PENDING</span>
                                    @elseif($report->status == 'process')
                                        <span class="badge px-3 py-1" style="background: #EBF0FF; color: #4272FF; font-size: 0.7rem; border-radius: 20px;">PROSES</span>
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
