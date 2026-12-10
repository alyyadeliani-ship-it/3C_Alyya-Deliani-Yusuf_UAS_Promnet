@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')
@section('page-heading', 'Kelola Kategori')

@section('content')

    @if (session('success'))
        <div class="alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-danger mb-3">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-danger mb-3">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-box">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h4>Daftar Kategori</h4>
                <p>Total kategori: {{ $categories->total() }}</p>
            </div>

            <a href="{{ route('admin.categories.create') }}"
               class="btn-primary-custom">
                + Tambah Kategori
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $category->name }}</td>

                            <td>
                                @if ($category->is_active)
                                    <span style="background: #e7efd7; color: #587a43; padding: 6px 12px; border-radius: 6px;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="background: #f8e4e8; color: #b94f68; padding: 6px 12px; border-radius: 6px;">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="btn-edit"
                                   style="margin-right: 8px;">
                                    Edit
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      style="display: inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                            <td colspan="4" style="text-align: center;">
                                Belum ada kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px;">
            {{ $categories->links() }}
        </div>

    </div>

@endsection
