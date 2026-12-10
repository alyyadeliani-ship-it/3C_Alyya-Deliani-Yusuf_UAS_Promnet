@extends('admin.layouts.app')

@section('title', 'Kelola Paket Foto')
@section('page-heading', 'Kelola Paket Foto')

@section('content')

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if(session('error'))
        <div class="alert-danger mb-3">
            {{ session('error') }}
        </div>
    @endif

    {{-- Notifikasi validasi --}}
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

    <div class="content-box">

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 25px;">
            <div>
                <h3 style="font-size: 19px; font-weight: bold; margin-bottom: 5px;">
                    Daftar Paket Foto
                </h3>

                <span style="color: #777; font-size: 14px;">
                    Total paket: {{ $packages->total() }}
                </span>
            </div>

            <a href="{{ route('admin.packages.create') }}"
               class="btn-primary-custom"
               style="text-decoration: none;">
                + Tambah Paket
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Paket</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($packages as $package)
                        <tr>
                            <td>
                                {{ $packages->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($package->image)
                                    <img
                                        src="{{ asset('storage/' . $package->image) }}"
                                        width="65"
                                        height="50"
                                        style="object-fit: cover; border-radius: 6px;"
                                        alt="Foto paket"
                                    >
                                @else
                                    <span style="color: #999; font-size: 13px;">
                                        Tidak ada foto
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $package->name }}
                            </td>

                            <td>
                                {{ $package->category->name ?? '-' }}
                            </td>

                            <td>
                                Rp{{ number_format($package->price, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $package->duration_minutes }} menit
                            </td>

                            <td>
                                @if($package->is_active)
                                    <span style="background: #e7efd7; color: #587a43; padding: 6px 10px; border-radius: 5px; font-size: 12px;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="background: #f8e4e8; color: #b94f68; padding: 6px 10px; border-radius: 5px; font-size: 12px;">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.packages.edit', $package->id) }}"
                                   class="btn-edit"
                                   style="text-decoration: none; display: inline-block; margin-bottom: 5px;">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.packages.destroy', $package->id) }}"
                                    method="POST"
                                    style="display: inline-block;"
                                    onsubmit="return confirm('Yakin ingin menghapus paket ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 35px; color: #777;">
                                Belum ada paket foto.
                                Silakan tambahkan paket baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $packages->links() }}
        </div>

    </div>

@endsection
