<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * Menampilkan daftar jadwal tayang.
     */
    public function index(): View
    {
        $schedules = Schedule::with('movie')
            ->withCount('bookings')
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->paginate(10);

        return view('admin.schedules.index', compact('schedules'));
    }

    /**
     * Menampilkan form tambah jadwal tayang.
     */
    public function create(): View
    {
        $movies = Movie::orderBy('title')->get();

        return view('admin.schedules.create', compact('movies'));
    }

    /**
     * Menyimpan jadwal tayang baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        Schedule::create($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal tayang berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail jadwal beserta pemesanannya.
     */
    public function show(Schedule $schedule): View
    {
        $schedule->load(['movie', 'bookings.user']);

        return view('admin.schedules.show', compact('schedule'));
    }

    /**
     * Menampilkan form edit jadwal tayang.
     */
    public function edit(Schedule $schedule): View
    {
        $movies = Movie::orderBy('title')->get();

        return view('admin.schedules.edit', compact('schedule', 'movies'));
    }

    /**
     * Memperbarui jadwal tayang.
     */
    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        $schedule->update($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal tayang berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal tayang jika belum terikat pemesanan.
     */
    public function destroy(Schedule $schedule): RedirectResponse
    {
        if ($schedule->bookings()->exists()) {
            return redirect()
                ->route('admin.schedules.index')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah digunakan pada transaksi pemesanan.');
        }

        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal tayang berhasil dihapus.');
    }

    /**
     * Validasi terpusat untuk create dan update jadwal.
     *
     * @return array<string, mixed>
     */
    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'movie_id' => ['required', 'exists:movies,id'],
            'show_date' => ['required', 'date'],
            'show_time' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/'],
            'studio' => ['required', 'string', 'max:50'],
            'ticket_price' => ['required', 'numeric', 'gt:0'],
            'seat_quota' => ['required', 'integer', 'min:1'],
        ]);
    }
}
