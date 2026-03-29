@extends('layouts.app')

@section('title', 'Buat Laporan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="d-flex align-items-center mb-4 animate-in">
            <a href="{{ route('user.items.index') }}" class="btn btn-sm me-3" style="background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 10px; padding: 8px 14px;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="fw-bold mb-0" style="letter-spacing: -0.5px;">Lapor Barang</h3>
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

                <form action="{{ route('user.items.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Type Toggle -->
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted d-block">Tipe Laporan</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="type" id="type_lost" value="lost" {{ old('type', 'lost') == 'lost' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary py-3" for="type_lost" style="border-radius: 12px 0 0 12px; font-size: 0.95rem;">
                                <i class="bi bi-exclamation-triangle me-1"></i> Barang Hilang
                            </label>

                            <input type="radio" class="btn-check" name="type" id="type_found" value="found" {{ old('type') == 'found' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary py-3" for="type_found" style="border-radius: 0 12px 12px 0; font-size: 0.95rem;">
                                <i class="bi bi-box-seam me-1"></i> Barang Ditemukan
                            </label>
                        </div>
                        @error('type')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Nama Barang</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: Dompet hitam, Kunci motor Honda..." value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-semibold text-muted">Kategori</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="" selected disabled>Pilih Kategori...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-semibold text-muted">Tanggal Hilang / Ditemukan</label>
                            <input type="date" name="date_occurred" class="form-control @error('date_occurred') is-invalid @enderror" value="{{ old('date_occurred', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                            @error('date_occurred')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Lokasi</label>
                        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" placeholder="Contoh: Kantin, Ruang kelas XII IPA 1, Parkiran motor..." value="{{ old('location') }}" required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Deskripsi Detail</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Jelaskan ciri-ciri barang secara detail: warna, merk, ukuran, tanda khusus..." required style="resize: none;">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Kontak (Opsional)</label>
                        <input type="text" name="contact_info" class="form-control @error('contact_info') is-invalid @enderror" placeholder="No. WhatsApp atau Line ID" value="{{ old('contact_info') }}">
                        <div class="form-text" style="font-size: 0.8rem;">Opsional. Biar orang bisa hubungi kamu langsung.</div>
                        @error('contact_info')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Foto Barang (Opsional)</label>
                        <input type="file" name="image" id="imageInput" class="form-control @error('image') is-invalid @enderror" accept="image/*">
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

    // Style active type buttons
    document.querySelectorAll('input[name="type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="type"] + label').forEach(label => {
                label.style.background = '';
                label.style.color = '';
                label.style.borderColor = '';
            });
            const label = this.nextElementSibling;
            if (this.value === 'lost') {
                label.style.background = '#E17055';
                label.style.color = '#fff';
                label.style.borderColor = '#E17055';
            } else {
                label.style.background = '#00B894';
                label.style.color = '#fff';
                label.style.borderColor = '#00B894';
            }
        });
        // Trigger on load
        if (radio.checked) radio.dispatchEvent(new Event('change'));
    });
</script>
@endsection
