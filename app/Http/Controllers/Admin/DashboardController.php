<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Gallery;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();

        $pendingBookings = Booking::where('status', 'pending')->count();

        $totalPackages = Package::count();

        $totalGalleries = Gallery::count();

        $totalPayments = Payment::count();

        return view('admin.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'totalPackages',
            'totalGalleries',
            'totalPayments'
        ));
    }
}
