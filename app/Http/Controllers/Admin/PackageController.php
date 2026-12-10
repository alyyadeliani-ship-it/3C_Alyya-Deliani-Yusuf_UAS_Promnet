<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    // Menampilkan daftar paket
    public function index()
    {
        $packages = Package::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    // Menampilkan form tambah paket
    public function create()
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.packages.create', compact('categories'));
    }

    // Menyimpan paket baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'max_people' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Membuat slug dari nama paket
        $validated['slug'] = Str::slug($validated['name']);

        // Menghindari slug yang sama
        if (Package::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] .= '-' . time();
        }

        // Mengubah fasilitas menjadi array
        $validated['facilities'] = !empty($validated['facilities'])
            ? array_filter(array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', $validated['facilities'])
            ))
            : [];

        // Menyimpan status aktif/nonaktif
        $validated['is_active'] = $request->boolean('is_active');

        // Menyimpan gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('packages', 'public');
        }

        Package::create($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil ditambahkan!');
    }

    // Menampilkan form edit paket
    public function edit(Package $package)
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.packages.edit', compact(
            'package',
            'categories'
        ));
    }

    // Memperbarui paket
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'max_people' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Membuat slug baru
        $slug = Str::slug($validated['name']);

        if (
            Package::where('slug', $slug)
                ->where('id', '!=', $package->id)
                ->exists()
        ) {
            $slug .= '-' . $package->id;
        }

        $validated['slug'] = $slug;

        // Mengubah fasilitas menjadi array
        $validated['facilities'] = !empty($validated['facilities'])
            ? array_filter(array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', $validated['facilities'])
            ))
            : [];

        // Menyimpan status aktif/nonaktif
        $validated['is_active'] = $request->boolean('is_active');

        // Mengganti gambar jika ada gambar baru
        if ($request->hasFile('image')) {

            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }

            $validated['image'] = $request->file('image')
                ->store('packages', 'public');
        }

        $package->update($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil diperbarui!');
    }

    // Menghapus atau menonaktifkan paket
    public function destroy(Package $package)
    {
        // Periksa apakah paket sudah digunakan dalam reservasi
        if ($package->bookings()->exists()) {

            // Paket tidak dihapus permanen agar riwayat reservasi aman
            $package->is_active = false;
            $package->save();

            return redirect()
                ->route('admin.packages.index')
                ->with(
                    'success',
                    'Paket berhasil dinonaktifkan karena sudah memiliki riwayat reservasi.'
                );
        }

        // Hapus gambar paket jika ada
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }

        // Hapus paket secara permanen
        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil dihapus!');
    }
}
