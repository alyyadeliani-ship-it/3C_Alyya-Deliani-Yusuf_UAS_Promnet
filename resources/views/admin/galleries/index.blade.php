@extends('admin.layouts.app')

@section('title', 'Manajemen Galeri')
@section('page-heading', 'Manajemen Galeri')

@push('styles')
<style>
    .gallery-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .gallery-table-wrap {
        overflow-x: auto;
    }

    .gallery-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .gallery-table th,
    .gallery-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
        font-size: 13px;
    }

    .gallery-table th {
        background: #f6f7f9;
        color: #666;
    }

    .badge-active {
        background: #e7efd7;
        color: #587a43;
        padding: 7px 11px;
        border-radius: 20px;
    }

    .badge-inactive {
        background: #f8e4e8;
        color: #b94f68;
        padding: 7px 11px;
        border-radius: 20px;
    }

    .badge-featured {
        background: #fff1d6;
        color: #987021;
        padding: 7px 11px;
        border-radius: 20px;
    }

    .empty-data {
        text-align: center !important;
        padding: 35px !important;
        color: #888;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media(max-width: 900px) {
        .gallery-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .gallery-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

    <div style="margin-bottom: 25px;">
        <h1 style="font-size: 28px; margin-bottom: 8px;">
            Kelola Galeri Foto
        </h1>
        <p style="color: #777;">
            Berikut daftar koleksi foto yang tersedia di Snatch Studio.
        </p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- STATISTIK -->
    <div class="gallery-stats">

        <div class="card">
            <p>Total Galeri</p>
            <h2>{{ \App\Models\Gallery::count() }}</h2>
        </div>

        <div class="card">
            <p>Galeri Aktif</p>
            <h2>{{ \App\Models\Gallery::where('is_active', true)->count() }}</h2>
        </div>

        <div class="card">
            <p>Galeri Unggulan</p>
            <h2>{{ \App\Models\Gallery::where('is_featured', true)->count() }}</h2>
        </div>

    </div>

    <!-- DAFTAR GALERI -->
    <div class="content-box">

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:20px;">

            <div>
                <h3 style="margin-bottom:7px;">Daftar Galeri</h3>
                <p style="color:#777; font-size:14px;">
                    Kelola seluruh koleksi foto studio.
                </p>
            </div>

            <a href="{{ route('admin.galleries.create') }}"
               class="btn-primary-custom">
                + Tambah Foto
            </a>

        </div>

        <div class="gallery-table-wrap">

            <table class="gallery-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Foto</th>
                        <th>Deskripsi</th>
                        <th>Unggulan</th>
                        <th>Status</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($galleries as $gallery)

                        <tr>
                            <td>
                                {{ $loop->iteration + ($galleries->currentPage() - 1) * $galleries->perPage() }}
                            </td>

                            <td>
                                <strong>{{ $gallery->title }}</strong>
                            </td>

                            <td>
                                {{ $gallery->description ?? '-' }}
                            </td>

                            <td>
                                {{ $gallery->image_path }}
                            </td>

                            <td>
                                @if($gallery->is_featured)
                                    <span class="badge-featured">Unggulan</span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($gallery->is_active)
                                    <span class="badge-active">Aktif</span>
                                @else
                                    <span class="badge-inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>{{ $gallery->sort_order }}</td>

                            <td>
                                <div style="display:flex; gap:6px;">

                                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-data">
                                Belum ada data galeri.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $galleries->links() }}
        </div>

    </div>

@endsection
