<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menampilkan seluruh data pemesanan tiket.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $bookings = Booking::with(['user', 'schedule.movie'])
            ->when(in_array($statusFilter, Booking::STATUSES, true), function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'statusFilter'));
    }

    /**
     * Memperbarui status pemesanan menjadi menunggu, dikonfirmasi, atau dibatalkan.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Booking::STATUSES)],
        ]);

        $newStatus = $validated['status'];

        $updated = DB::transaction(function () use ($booking, $newStatus): bool {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            // Jika mengaktifkan kembali booking yang dibatalkan, pastikan kuota kursi mencukupi.
            if ($lockedBooking->status === Booking::STATUS_DIBATALKAN && $newStatus !== Booking::STATUS_DIBATALKAN) {
                $schedule = Schedule::lockForUpdate()->findOrFail($lockedBooking->schedule_id);
                $bookedSeats = (int) $schedule->bookings()
                    ->where('status', '!=', Booking::STATUS_DIBATALKAN)
                    ->sum('quantity');
                $availableSeats = $schedule->seat_quota - $bookedSeats;

                if ($lockedBooking->quantity > $availableSeats) {
                    return false;
                }
            }

            $lockedBooking->update(['status' => $newStatus]);

            return true;
        });

        if (! $updated) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Status tidak dapat diubah karena kuota kursi jadwal sudah tidak mencukupi.');
        }

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Status pemesanan berhasil diperbarui.');
    }
}
