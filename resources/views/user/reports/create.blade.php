@extends('layouts.app')

@section('title', 'Buat Laporan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="d-flex align-items-center mb-4 animate-in">
            <a href="{{ route('user.reports.index') }}" class="btn btn-sm me-3" style="background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 10px; padding: 8px 14px;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0" style="letter-spacing: -0.5px;">Lapor Kerusakan</h3>
        </div>

        <div class="card border-0 animate-in animate-in-delay-1">
            <div class="card-body p-4 p-md-5">
                @if($errors->any())
                    <div class="alert border-0 mb-4 py-3 px-4" role="alert" style="background: #fee2e2; color: #991b1b; border-radius: 12px;">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-circle-fill me-2 mt-1"></i>
                            <div>
                                <strong>Oops!</strong> Ada masalah:
                                <ul class="mb-0 mt-1 small ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('user.reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-semibold text-muted">Ruangan</label>
                            <select name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                                <option value="" selected disabled>Pilih Ruangan...</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>{{ $room->name }}</option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-semibold text-muted">Detail Lokasi</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" placeholder="Contoh: Pojok kiri, Dekat jendela..." value="{{ old('location') }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted d-block">Tingkat Prioritas</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="priority" id="low" value="low" {{ old('priority', 'low') == 'low' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary py-2" for="low" style="border-radius: 10px 0 0 10px; font-size: 0.9rem;">
                                Low
                            </label>

                            <input type="radio" class="btn-check" name="priority" id="medium" value="medium" {{ old('priority') == 'medium' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary py-2" for="medium" style="font-size: 0.9rem;">
                                Medium
                            </label>

                            <input type="radio" class="btn-check" name="priority" id="high" value="high" {{ old('priority') == 'high' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary py-2" for="high" style="border-radius: 0 10px 10px 0; font-size: 0.9rem;">
                                High
                            </label>
                        </div>
                        @error('priority')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Deskripsi Kerusakan</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Jelaskan secara detail apa yang rusak..." required style="resize: none;">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Foto Bukti</label>
                        <input type="file" name="image" id="imageInput" class="form-control @error('image') is-invalid @enderror" accept="image/*" required>
                        <div class="form-text" style="font-size: 0.8rem;">Format: JPG, PNG, JPEG, WEBP. Max 2MB.</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3 d-none" id="previewContainer">
                            <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 180px; border: 1.5px solid var(--gray-200); border-radius: 12px !important;">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius: 12px; font-size: 0.95rem;">
                        <i class="bi bi-send-fill me-2"></i> Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('imageInput').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            document.getElementById('imagePreview').src = URL.createObjectURL(file);
            document.getElementById('previewContainer').classList.remove('d-none');
        }
    };
</script>
@endsection
