<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Package;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->latest()
            ->get();

        $packages = Package::where('is_active', true)
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        $galleries = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        return view('home', compact(
            'categories',
            'packages',
            'galleries'
        ));
    }
}
