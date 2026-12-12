<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'show_date',
        'show_time',
        'studio',
        'ticket_price',
        'seat_quota',
    ];

    protected function casts(): array
    {
        return [
            'show_date' => 'date',
            'ticket_price' => 'decimal:2',
            'seat_quota' => 'integer',
        ];
    }

    /**
     * Relasi jadwal dimiliki satu film.
     */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    /**
     * Relasi jadwal memiliki banyak pemesanan.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Menghitung sisa kuota kursi tersedia (tidak termasuk yang dibatalkan).
     */
    public function remainingQuota(): int
    {
        $booked = (int) $this->bookings()
            ->where('status', '!=', Booking::STATUS_DIBATALKAN)
            ->sum('quantity');

        return max(0, $this->seat_quota - $booked);
    }
}
