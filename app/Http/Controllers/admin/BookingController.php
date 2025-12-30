<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('mobil')->latest()->get();
        return view('admin.booking', compact('bookings'));
    }

    public function approve($id)
    {
        Booking::findOrFail($id)->update(['status' => 'aktif']);
        return back()->with('success', 'Booking berhasil disetujui');
    }

    public function reject($id)
    {
        Booking::findOrFail($id)->update(['status' => 'ditolak']);
        return back()->with('success', 'Booking berhasil ditolak');
    }

    public function destroy($id)
    {
        Booking::destroy($id);
        return back()->with('success', 'Data booking berhasil dihapus');
    }
}
