<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Movie extends Model
{
    use HasFactory;

    public const STATUS_TAYANG = 'tayang';
    public const STATUS_TIDAK_TAYANG = 'tidak_tayang';

    protected $fillable = [
        'title',
        'genre',
        'duration',
        'age_rating',
        'description',
        'poster',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
        ];
    }

    /**
     * Relasi film memiliki banyak jadwal tayang.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Relasi film memiliki banyak pemesanan melalui jadwal tayang.
     */
    public function bookings(): HasManyThrough
    {
        return $this->hasManyThrough(Booking::class, Schedule::class);
    }
}
