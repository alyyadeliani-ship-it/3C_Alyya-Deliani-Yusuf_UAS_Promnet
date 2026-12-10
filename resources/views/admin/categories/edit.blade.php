@extends('admin.layouts.app')

@section('title', 'Edit Kategori')
@section('page-heading', 'Edit Kategori')

@section('content')

    <div class="content-box mb-4">
        <h3>Edit Kategori</h3>
        <p>Perbarui informasi kategori Snatch Studio.</p>
    </div>

    <div class="content-box">

        <h4 style="margin-bottom: 25px;">Formulir Edit Kategori</h4>

        {{-- Notifikasi kesalahan --}}
        @if ($errors->any())
            <div class="alert-danger mb-3">
                <strong>Periksa kembali data:</strong>
                <ul style="margin: 10px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Nama Kategori --}}
            <div class="form-group">
                <label for="name">Nama Kategori</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control-custom"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Contoh: Family Photo"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label for="description">Deskripsi Kategori</label>

                <textarea
                    id="description"
                    name="description"
                    class="form-control-custom"
                    style="min-height: 120px; resize: vertical;"
                    placeholder="Masukkan deskripsi kategori..."
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Gambar Kategori --}}
            <div class="form-group">
                <label for="image">Ganti Gambar Kategori</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    class="form-control-custom"
                    accept="image/jpeg,image/png,image/jpg"
                >

                <small style="color: #777; display: block; margin-top: 7px;">
                    Format gambar JPG, JPEG, PNG. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>

                @if ($category->image)
                    <div style="margin-top: 15px;">
                        <p style="margin-bottom: 8px; font-weight: bold;">
                            Gambar saat ini:
                        </p>

                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="Gambar kategori"
                            style="width: 150px; height: 110px; object-fit: cover; border-radius: 8px;"
                        >
                    </div>
                @endif

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Status Kategori --}}
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 10px; font-weight: normal;">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                    >

                    Aktifkan kategori
                </label>
            </div>

            {{-- Tombol --}}
            <div style="margin-top: 25px;">

                <a href="{{ route('admin.categories.index') }}"
                   style="display: inline-block; padding: 10px 17px; background: #eee; color: #333; border-radius: 7px; text-decoration: none; margin-right: 8px;">
                    Kembali
                </a>

                <button type="submit" class="btn-primary-custom">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

@endsection

@push('styles')
<style>
    .error {
        color: #b52d55;
        font-size: 13px;
        margin-top: 7px;
    }

    input[type="checkbox"] {
        accent-color: #c94f78;
        width: 16px;
        height: 16px;
    }
</style>
@endpush
