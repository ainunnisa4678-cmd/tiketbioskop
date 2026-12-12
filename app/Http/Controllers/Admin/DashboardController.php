<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan data film, jadwal, dan pemesanan pada dashboard admin.
     */
    public function index(): View
    {
        $totalMovies = Movie::count();
        $activeMovies = Movie::where('status', Movie::STATUS_TAYANG)->count();
        $totalSchedules = Schedule::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', Booking::STATUS_MENUNGGU)->count();
        $confirmedBookings = Booking::where('status', Booking::STATUS_DIKONFIRMASI)->count();
        $recentBookings = Booking::with(['user', 'schedule.movie'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMovies',
            'activeMovies',
            'totalSchedules',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'recentBookings',
        ));
    }
}
