@extends('admin.layouts.app')

@section('title', 'Edit Galeri')
@section('page-heading', 'Edit Foto Galeri')

@section('content')

    <div style="margin-bottom: 25px;">
        <h1 style="font-size: 28px; margin-bottom: 8px;">
            Edit Foto Galeri
        </h1>
        <p style="color: #777;">
            Perbarui informasi koleksi foto Snatch Studio.
        </p>
    </div>

    <div class="content-box" style="max-width: 850px;">

        <h3 style="margin-bottom: 8px;">Informasi Foto</h3>

        <p style="color: #777; margin-bottom: 25px; font-size: 14px;">
            Ubah informasi foto sesuai kebutuhan.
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

        <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Foto</label>
                <input
                    type="text"
                    name="title"
                    class="form-control-custom"
                    value="{{ old('title', $gallery->title) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea
                    name="description"
                    class="form-control-custom"
                    rows="4"
                >{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Path Gambar</label>
                <input
                    type="text"
                    name="image_path"
                    class="form-control-custom"
                    value="{{ old('image_path', $gallery->image_path) }}"
                    required
                >
                <small style="color: #888;">
                    Untuk sementara gunakan path gambar yang sudah tersimpan.
                </small>
            </div>

            <div class="form-group">
                <label>Urutan Tampilan</label>
                <input
                    type="number"
                    name="sort_order"
                    class="form-control-custom"
                    value="{{ old('sort_order', $gallery->sort_order) }}"
                    min="0"
                >
            </div>

            <div class="form-group">
                <label style="font-weight: normal;">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        {{ old('is_featured', $gallery->is_featured) ? 'checked' : '' }}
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
                        {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}
                    >
                    Aktifkan foto galeri
                </label>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 25px;">

                <button type="submit" class="btn-primary-custom">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.galleries.index') }}"
                   class="btn-edit"
                   style="padding: 11px 17px;">
                    Kembali
                </a>

            </div>

        </form>

    </div>

@endsection
