<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bioskop.test'],
            [
                'name' => 'Administrator Bioskop',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@bioskop.test'],
            [
                'name' => 'Pengguna Bioskop',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $movies = [
            [
                'title' => 'Laskar Cahaya Nusantara',
                'genre' => 'Drama',
                'duration' => 124,
                'age_rating' => '13+',
                'description' => 'Kisah perjuangan sekelompok pemuda membangun kembali bioskop rakyat di kota kecil.',
                'status' => Movie::STATUS_TAYANG,
            ],
            [
                'title' => 'Galaksi Senja',
                'genre' => 'Sci-Fi',
                'duration' => 138,
                'age_rating' => '13+',
                'description' => 'Ekspedisi luar angkasa mencari sinyal misterius dari tepi tata surya.',
                'status' => Movie::STATUS_TAYANG,
            ],
            [
                'title' => 'Misteri Kereta Malam',
                'genre' => 'Thriller',
                'duration' => 112,
                'age_rating' => '17+',
                'description' => 'Seorang detektif memecahkan teka-teki hilangnya penumpang di perjalanan kereta malam.',
                'status' => Movie::STATUS_TAYANG,
            ],
        ];

        foreach ($movies as $index => $movieData) {
            $movie = Movie::firstOrCreate(
                ['title' => $movieData['title']],
                $movieData
            );

            if ($movie->schedules()->count() === 0) {
                Schedule::create([
                    'movie_id' => $movie->id,
                    'show_date' => now()->addDays($index + 1)->toDateString(),
                    'show_time' => '14:30:00',
                    'studio' => 'Studio ' . ($index + 1),
                    'ticket_price' => 45000 + ($index * 5000),
                    'seat_quota' => 40,
                ]);

                Schedule::create([
                    'movie_id' => $movie->id,
                    'show_date' => now()->addDays($index + 1)->toDateString(),
                    'show_time' => '19:00:00',
                    'studio' => 'Studio ' . ($index + 1),
                    'ticket_price' => 55000 + ($index * 5000),
                    'seat_quota' => 40,
                ]);
            }
        }
    }
}
