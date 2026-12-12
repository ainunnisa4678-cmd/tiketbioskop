<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserBookingController extends Controller
{
    /**
     * Menampilkan riwayat pemesanan milik user yang sedang login.
     */
    public function index(): View
    {
        $bookings = Booking::with(['schedule.movie'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }

    /**
     * Menampilkan form pemesanan tiket untuk jadwal tertentu.
     */
    public function create(Schedule $schedule): View|RedirectResponse
    {
        $schedule->load('movie');

        if (! $schedule->movie || $schedule->movie->status !== Movie::STATUS_TAYANG) {
            return redirect()
                ->route('user.home')
                ->with('error', 'Film untuk jadwal ini sedang tidak tayang.');
        }

        $remainingQuota = $schedule->remainingQuota();

        return view('user.bookings.create', compact('schedule', 'remainingQuota'));
    }

    /**
     * Menyimpan pemesanan tiket dengan validasi kuota dan perhitungan harga di server.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = (int) $validated['quantity'];

        $booking = DB::transaction(function () use ($validated, $quantity): Booking {
            $schedule = Schedule::with('movie')
                ->lockForUpdate()
                ->findOrFail($validated['schedule_id']);

            if (! $schedule->movie || $schedule->movie->status !== Movie::STATUS_TAYANG) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'Jadwal film ini tidak tersedia untuk pemesanan.',
                ]);
            }

            $bookedSeats = (int) $schedule->bookings()
                ->where('status', '!=', Booking::STATUS_DIBATALKAN)
                ->sum('quantity');

            $availableSeats = max(0, $schedule->seat_quota - $bookedSeats);

            if ($quantity > $availableSeats) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah tiket melebihi kuota kursi tersisa ({$availableSeats} kursi).",
                ]);
            }

            $totalPrice = number_format((float) $schedule->ticket_price * $quantity, 2, '.', '');

            return Booking::create([
                'booking_code' => $this->generateUniqueBookingCode(),
                'user_id' => Auth::id(),
                'schedule_id' => $schedule->id,
                'booking_date' => now(),
                'quantity' => $quantity,
                'total_price' => $totalPrice,
                'status' => Booking::STATUS_MENUNGGU,
            ]);
        });

        return redirect()
            ->route('user.bookings.show', $booking)
            ->with('success', 'Pemesanan tiket berhasil dibuat dengan kode '.$booking->booking_code.'.');
    }

    /**
     * Menampilkan detail pemesanan milik user (menolak akses jika milik user lain).
     */
    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['schedule.movie', 'user']);

        return view('user.bookings.show', compact('booking'));
    }

    /**
     * Membatalkan pemesanan milik user yang masih berstatus menunggu.
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        if ($booking->status !== Booking::STATUS_MENUNGGU) {
            return redirect()
                ->route('user.bookings.index')
                ->with('error', 'Hanya pemesanan dengan status menunggu yang dapat dibatalkan.');
        }

        $booking->update([
            'status' => Booking::STATUS_DIBATALKAN,
        ]);

        return redirect()
            ->route('user.bookings.index')
            ->with('success', 'Pemesanan '.$booking->booking_code.' berhasil dibatalkan.');
    }

    /**
     * Menghasilkan kode booking unik maksimal 30 karakter.
     */
    private function generateUniqueBookingCode(): string
    {
        do {
            $code = 'BK-'.now()->format('YmdHis').'-'.strtoupper(Str::random(5));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }
}
