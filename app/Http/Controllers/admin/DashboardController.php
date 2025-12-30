<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\User;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalMobil'   => Mobil::count(),
            'bookingMasuk' => Booking::where('status', 'menunggu')->count(),
            'bookingAktif' => Booking::where('status', 'aktif')->count(),
            'totalUser'    => User::where('role', 'user')->count(),
        ]);
    }
}
