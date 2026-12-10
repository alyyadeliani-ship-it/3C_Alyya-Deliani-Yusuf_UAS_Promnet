<?php

namespace App\Http\Controllers;

use App\Models\Package;

class PackageController extends Controller
{
    // Menampilkan semua paket foto untuk customer
    public function index()
    {
        $packages = Package::with('category')
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('packages.index', compact('packages'));
    }

    // Menampilkan detail satu paket foto
    public function show(Package $package)
    {
        abort_unless($package->is_active, 404);

        $package->load('category');

        return view('packages.show', compact('package'));
    }
}
