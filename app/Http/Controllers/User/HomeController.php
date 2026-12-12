<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama dengan daftar film yang sedang tayang.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $movies = Movie::where('status', Movie::STATUS_TAYANG)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('genre', 'like', "%{$search}%");
                });
            })
            ->withCount('schedules')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.home', compact('movies', 'search'));
    }

    /**
     * Menampilkan detail film dan jadwal tayangnya.
     */
    public function show(Movie $movie): View
    {
        $movie->load([
            'schedules' => fn ($query) => $query
                ->withSum(['bookings as booked_seats' => fn ($q) => $q->where('status', '!=', Booking::STATUS_DIBATALKAN)], 'quantity')
                ->orderBy('show_date')
                ->orderBy('show_time'),
        ]);

        return view('user.movies.show', compact('movie'));
    }
}
