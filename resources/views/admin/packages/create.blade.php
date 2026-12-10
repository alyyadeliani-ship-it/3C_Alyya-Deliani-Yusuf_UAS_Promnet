@extends('admin.layouts.app')

@section('title', 'Tambah Paket Foto')
@section('page-heading', 'Tambah Paket Foto')

@section('content')

    <div class="content-box mb-4">
        <h3 style="font-weight: bold; margin-bottom: 8px;">
            Tambah Paket Foto
        </h3>

        <p style="color: #777; margin-bottom: 0;">
            Tambahkan paket fotografi baru untuk Snatch Studio.
        </p>
    </div>

    <div class="content-box">

        <h3 style="font-size: 19px; font-weight: bold; margin-bottom: 25px;">
            Formulir Paket Foto
        </h3>

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="alert-danger mb-3">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.packages.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 20px;">

                {{-- Nama Paket --}}
                <div class="form-group">
                    <label>Nama Paket</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control-custom"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Family Photoshoot"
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
                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                        value="{{ old('price') }}"
                        min="0"
                        placeholder="Contoh: 350000"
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
                        value="{{ old('duration_minutes') }}"
                        min="1"
                        placeholder="Contoh: 60"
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
                        value="{{ old('max_people', 1) }}"
                        min="1"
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
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>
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
                        placeholder="Tuliskan deskripsi paket..."
                    >{{ old('description') }}</textarea>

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
                        placeholder="Contoh: 10 file foto edit, 2 background, cetak foto"
                    >{{ old('facilities') }}</textarea>

                    <small style="color: #777;">
                        Pisahkan setiap fasilitas dengan tanda koma (,).
                    </small>

                    @error('facilities')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Foto --}}
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Foto Paket</label>
                    <input
                        type="file"
                        name="image"
                        class="form-control-custom"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small style="color: #777;">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('image')
                        <small style="color: #c94f78;">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div style="display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap;">

                <button type="submit" class="btn-primary-custom">
                    Simpan Paket
                </button>

                <a href="{{ route('admin.packages.index') }}"
                   class="btn-edit"
                   style="text-decoration: none; padding: 11px 17px;">
                    Kembali
                </a>

            </div>

        </form>

    </div>

@endsection
