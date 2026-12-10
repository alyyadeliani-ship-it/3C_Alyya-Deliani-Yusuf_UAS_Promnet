@extends('admin.layouts.app')

@section('title', 'Tambah Galeri')
@section('page-heading', 'Tambah Foto Galeri')

@section('content')

<div style="margin-bottom: 25px;">
    <h1 style="font-size: 28px; margin-bottom: 8px;">
        Tambah Foto Galeri
    </h1>
    <p style="color: #777;">
        Tambahkan koleksi foto baru ke Snatch Studio.
    </p>
</div>

<div class="content-box" style="max-width: 850px;">

    <h3 style="margin-bottom: 8px;">Informasi Foto</h3>

    <p style="color: #777; margin-bottom: 25px; font-size: 14px;">
        Lengkapi informasi foto yang akan ditampilkan pada galeri.
    </p>

    @if($errors->any())
        <div class="alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.galleries.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="form-group">
            <label>Judul Foto</label>
            <input
                type="text"
                name="title"
                class="form-control-custom"
                value="{{ old('title') }}"
                placeholder="Contoh: Prewedding Outdoor"
                required
            >
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea
                name="description"
                class="form-control-custom"
                rows="4"
                placeholder="Masukkan deskripsi foto..."
            >{{ old('description') }}</textarea>
        </div>

        <!-- UPLOAD FOTO -->
        <div class="form-group">
            <label>Upload Foto</label>

            <input
                type="file"
                name="image"
                id="image"
                class="form-control-custom"
                accept="image/jpeg,image/png,image/webp"
                required
            >

            <small style="color: #888; display: block; margin-top: 7px;">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 2 MB.
            </small>

            <!-- Preview foto -->
            <div id="preview-container" style="display: none; margin-top: 15px;">
                <p style="font-weight: 600; margin-bottom: 8px;">
                    Preview Foto:
                </p>

                <img
                    id="image-preview"
                    src=""
                    alt="Preview foto galeri"
                    style="
                        width: 220px;
                        height: 160px;
                        object-fit: cover;
                        border-radius: 10px;
                        border: 1px solid #ddd;
                    "
                >
            </div>
        </div>

        <div class="form-group">
            <label>Urutan Tampilan</label>
            <input
                type="number"
                name="sort_order"
                class="form-control-custom"
                value="{{ old('sort_order', 0) }}"
                min="0"
            >
        </div>

        <div class="form-group">
            <label style="font-weight: normal;">
                <input
                    type="checkbox"
                    name="is_featured"
                    value="1"
                    {{ old('is_featured') ? 'checked' : '' }}
                >
                Jadikan foto unggulan
            </label>
        </div>

        <div class="form-group">
            <label style="font-weight: normal;">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', '1') ? 'checked' : '' }}
                >
                Aktifkan foto galeri
            </label>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">

            <button type="submit" class="btn-primary-custom">
                Simpan Foto
            </button>

            <a
                href="{{ route('admin.galleries.index') }}"
                class="btn-edit"
                style="padding: 11px 17px;"
            >
                Kembali
            </a>

        </div>

    </form>

</div>

<script>
    const imageInput = document.getElementById('image');
    const previewContainer = document.getElementById('preview-container');
    const imagePreview = document.getElementById('image-preview');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            previewContainer.style.display = 'block';
        } else {
            imagePreview.src = '';
            previewContainer.style.display = 'none';
        }
    });
</script>

@endsection
