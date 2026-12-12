<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MovieController extends Controller
{
    /**
     * Menampilkan daftar data film.
     */
    public function index(): View
    {
        $movies = Movie::withCount('schedules')
            ->latest()
            ->paginate(10);

        return view('admin.movies.index', compact('movies'));
    }

    /**
     * Menampilkan form tambah film.
     */
    public function create(): View
    {
        return view('admin.movies.create');
    }

    /**
     * Menyimpan data film baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMovie($request);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Movie::create($validated);

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Data film berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail film beserta jadwalnya.
     */
    public function show(Movie $movie): View
    {
        $movie->load(['schedules' => fn ($query) => $query->orderBy('show_date')->orderBy('show_time')]);

        return view('admin.movies.show', compact('movie'));
    }

    /**
     * Menampilkan form edit film.
     */
    public function edit(Movie $movie): View
    {
        return view('admin.movies.edit', compact('movie'));
    }

    /**
     * Memperbarui data film.
     */
    public function update(Request $request, Movie $movie): RedirectResponse
    {
        $validated = $this->validateMovie($request);

        if ($request->hasFile('poster')) {
            if ($movie->poster) {
                Storage::disk('public')->delete($movie->poster);
            }
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $movie->update($validated);

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Data film berhasil diperbarui.');
    }

    /**
     * Menghapus film jika tidak memiliki jadwal maupun transaksi pemesanan.
     */
    public function destroy(Movie $movie): RedirectResponse
    {
        if ($movie->schedules()->exists() || $movie->bookings()->exists()) {
            return redirect()
                ->route('admin.movies.index')
                ->with('error', 'Film tidak dapat dihapus karena masih digunakan pada jadwal atau transaksi pemesanan.');
        }

        if ($movie->poster) {
            Storage::disk('public')->delete($movie->poster);
        }

        $movie->delete();

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Data film berhasil dihapus.');
    }

    /**
     * Validasi terpusat untuk create dan update film.
     *
     * @return array<string, mixed>
     */
    private function validateMovie(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'integer', 'min:1'],
            'age_rating' => ['required', 'string', 'max:10'],
            'description' => ['required', 'string'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:'.Movie::STATUS_TAYANG.','.Movie::STATUS_TIDAK_TAYANG],
        ]);
    }
}
