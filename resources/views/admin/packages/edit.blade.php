@extends('admin.layouts.app')

@section('title', 'Edit Paket Foto')
@section('page-heading', 'Edit Paket Foto')

@section('content')

    <div class="content-box mb-4">
        <h3 style="font-weight: bold; margin-bottom: 8px;">
            Edit Paket Foto
        </h3>

        <p style="color: #777; margin-bottom: 0;">
            Perbarui informasi paket foto Snatch Studio.
        </p>
    </div>

    <div class="content-box">

        <h3 style="font-size: 19px; font-weight: bold; margin-bottom: 25px;">
            Formulir Edit Paket Foto
        </h3>

        {{-- Notifikasi error --}}
        @if($errors->any())
            <div class="alert-danger mb-3">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.packages.update', $package->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 20px;">

                {{-- Nama Paket --}}
                <div class="form-group">
                    <label>Nama Paket</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control-custom"
                        value="{{ old('name', $package->name) }}"
                        required
                    >

                    @error('name')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control-custom" required>
                        <option value="">Pilih Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $package->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="form-group">
                    <label>Harga Paket (Rp)</label>
                    <input
                        type="number"
                        name="price"
                        class="form-control-custom"
                        min="0"
                        value="{{ old('price', $package->price) }}"
                        required
                    >

                    @error('price')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Durasi --}}
                <div class="form-group">
                    <label>Durasi (Menit)</label>
                    <input
                        type="number"
                        name="duration_minutes"
                        class="form-control-custom"
                        min="1"
                        value="{{ old('duration_minutes', $package->duration_minutes) }}"
                        required
                    >

                    @error('duration_minutes')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Maksimal Orang --}}
                <div class="form-group">
                    <label>Maksimal Jumlah Orang</label>
                    <input
                        type="number"
                        name="max_people"
                        class="form-control-custom"
                        min="1"
                        value="{{ old('max_people', $package->max_people) }}"
                        required
                    >

                    @error('max_people')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label>Status Paket</label>
                    <select name="is_active" class="form-control-custom" required>
                        <option value="1"
                            {{ old('is_active', $package->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0"
                            {{ old('is_active', $package->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                {{-- Deskripsi --}}
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Deskripsi Paket</label>
                    <textarea
                        name="description"
                        class="form-control-custom"
                        style="min-height: 100px; resize: vertical;"
                    >{{ old('description', $package->description) }}</textarea>

                    @error('description')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Fasilitas --}}
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Fasilitas Paket</label>
                    <textarea
                        name="facilities"
                        class="form-control-custom"
                        style="min-height: 100px; resize: vertical;"
                        placeholder="Satu fasilitas per baris"
                    >{{ old('facilities', is_array($package->facilities) ? implode("\n", $package->facilities) : '') }}</textarea>

                    <small style="color: #777;">
                        Tulis satu fasilitas pada setiap baris.
                    </small>

                    @error('facilities')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Foto saat ini --}}
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Foto Paket Saat Ini</label>

                    <div style="margin-top: 10px;">
                        @if($package->image)
                            <img
                                src="{{ asset('storage/' . $package->image) }}"
                                width="150"
                                style="border-radius: 8px; object-fit: cover;"
                                alt="Foto paket saat ini"
                            >
                        @else
                            <p style="color: #999;">
                                Belum ada foto.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Ganti foto --}}
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Ganti Foto Paket (Opsional)</label>
                    <input
                        type="file"
                        name="image"
                        class="form-control-custom"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small style="color: #777;">
                        Kosongkan jika tidak ingin mengganti foto. Maksimal ukuran 2 MB.
                    </small>

                    @error('image')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div style="display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap;">

                <button type="submit" class="btn-primary-custom">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.packages.index') }}"
                   class="btn-edit"
                   style="text-decoration: none; padding: 11px 17px;">
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection
