<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Menentukan apakah user boleh melihat detail booking.
     */
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    /**
     * Menentukan apakah user boleh membatalkan booking miliknya.
     */
    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isUser() && $booking->user_id === $user->id;
    }
}
