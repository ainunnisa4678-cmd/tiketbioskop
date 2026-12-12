<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BioskopChecklistTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Bioskop',
            'email' => 'admin@bioskop.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    private function createUser(string $email = 'user@bioskop.test'): User
    {
        return User::factory()->create([
            'name' => 'User Bioskop',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }

    private function createMovie(array $overrides = []): Movie
    {
        return Movie::create(array_merge([
            'title' => 'Film Uji',
            'genre' => 'Drama',
            'duration' => 120,
            'age_rating' => '13+',
            'description' => 'Deskripsi film uji.',
            'status' => Movie::STATUS_TAYANG,
        ], $overrides));
    }

    private function createSchedule(Movie $movie, array $overrides = []): Schedule
    {
        return Schedule::create(array_merge([
            'movie_id' => $movie->id,
            'show_date' => now()->addDay()->toDateString(),
            'show_time' => '19:00:00',
            'studio' => 'Studio 1',
            'ticket_price' => 50000,
            'seat_quota' => 20,
        ], $overrides));
    }

    public function test_01_admin_can_login_and_access_admin_dashboard(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');
    }

    public function test_02_user_can_login_and_register_to_user_home(): void
    {
        $user = $this->createUser();

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('user.home'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout');
        $this->assertGuest();

        $registerResponse = $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@bioskop.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertRedirect(route('user.home'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@bioskop.test',
            'role' => 'user',
        ]);
    }

    public function test_03_user_cannot_access_admin_dashboard(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.movies.index'))
            ->assertForbidden();
    }

    public function test_04_admin_can_create_movie_with_validation_and_poster(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $invalidResponse = $this->actingAs($admin)
            ->post(route('admin.movies.store'), [
                'title' => '',
                'genre' => 'Aksi',
                'duration' => 0,
                'age_rating' => '13+',
                'description' => 'Sinopsis singkat',
                'status' => 'tayang',
            ]);

        $invalidResponse->assertSessionHasErrors(['title', 'duration']);

        $poster = UploadedFile::fake()->image('poster.jpg', 300, 400);

        $response = $this->actingAs($admin)
            ->post(route('admin.movies.store'), [
                'title' => 'Petualangan Baru',
                'genre' => 'Aksi',
                'duration' => 135,
                'age_rating' => '13+',
                'description' => 'Sinopsis petualangan baru.',
                'poster' => $poster,
                'status' => Movie::STATUS_TAYANG,
            ]);

        $response->assertRedirect(route('admin.movies.index'));
        $movie = Movie::where('title', 'Petualangan Baru')->first();

        $this->assertNotNull($movie);
        $this->assertNotNull($movie->poster);
        Storage::disk('public')->assertExists($movie->poster);
    }

    public function test_05_admin_can_update_movie(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $oldPoster = UploadedFile::fake()->image('old.jpg')->store('posters', 'public');
        $movie = $this->createMovie(['poster' => $oldPoster]);

        $newPoster = UploadedFile::fake()->image('new.png');

        $response = $this->actingAs($admin)
            ->put(route('admin.movies.update', $movie), [
                'title' => 'Film Uji Diperbarui',
                'genre' => 'Sci-Fi',
                'duration' => 145,
                'age_rating' => '17+',
                'description' => 'Deskripsi terbaru.',
                'poster' => $newPoster,
                'status' => Movie::STATUS_TIDAK_TAYANG,
            ]);

        $response->assertRedirect(route('admin.movies.index'));
        $movie->refresh();

        $this->assertSame('Film Uji Diperbarui', $movie->title);
        $this->assertSame(145, $movie->duration);
        $this->assertSame(Movie::STATUS_TIDAK_TAYANG, $movie->status);
        Storage::disk('public')->assertMissing($oldPoster);
        Storage::disk('public')->assertExists($movie->poster);
    }

    public function test_06_admin_can_delete_unused_movie_and_cannot_delete_movie_with_schedule_or_booking(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $unusedMovie = $this->createMovie(['title' => 'Film Tanpa Jadwal']);
        $this->actingAs($admin)
            ->delete(route('admin.movies.destroy', $unusedMovie))
            ->assertRedirect(route('admin.movies.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('movies', ['id' => $unusedMovie->id]);

        $usedMovie = $this->createMovie(['title' => 'Film Terikat Jadwal']);
        $schedule = $this->createSchedule($usedMovie);
        Booking::create([
            'booking_code' => 'BK-TEST-001',
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now(),
            'quantity' => 2,
            'total_price' => 100000,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.movies.destroy', $usedMovie))
            ->assertRedirect(route('admin.movies.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('movies', ['id' => $usedMovie->id]);
    }

    public function test_07_admin_can_crud_schedules_and_block_delete_when_booked(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();
        $movie = $this->createMovie();

        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), [
                'movie_id' => $movie->id,
                'show_date' => now()->addDays(2)->toDateString(),
                'show_time' => '16:30',
                'studio' => 'Studio 2',
                'ticket_price' => 45000,
                'seat_quota' => 30,
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $schedule = Schedule::where('studio', 'Studio 2')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.schedules.show', $schedule))
            ->assertOk()
            ->assertSee('Studio 2');

        $this->actingAs($admin)
            ->put(route('admin.schedules.update', $schedule), [
                'movie_id' => $movie->id,
                'show_date' => now()->addDays(3)->toDateString(),
                'show_time' => '20:15',
                'studio' => 'Studio Premier',
                'ticket_price' => 75000,
                'seat_quota' => 25,
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $schedule->refresh();
        $this->assertSame('Studio Premier', $schedule->studio);
        $this->assertSame('75000.00', $schedule->ticket_price);

        $unusedSchedule = $this->createSchedule($movie, ['studio' => 'Studio Kosong']);
        $this->actingAs($admin)
            ->delete(route('admin.schedules.destroy', $unusedSchedule))
            ->assertRedirect(route('admin.schedules.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('schedules', ['id' => $unusedSchedule->id]);

        Booking::create([
            'booking_code' => 'BK-TEST-002',
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now(),
            'quantity' => 1,
            'total_price' => 75000,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.schedules.destroy', $schedule))
            ->assertRedirect(route('admin.schedules.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('schedules', ['id' => $schedule->id]);
    }

    public function test_08_user_can_view_active_movies_and_schedule_details(): void
    {
        $user = $this->createUser();
        $activeMovie = $this->createMovie(['title' => 'Film Sedang Tayang']);
        $inactiveMovie = $this->createMovie([
            'title' => 'Film Arsip',
            'status' => Movie::STATUS_TIDAK_TAYANG,
        ]);
        $this->createSchedule($activeMovie, [
            'studio' => 'Studio Utama',
            'ticket_price' => 60000,
        ]);

        $this->actingAs($user)
            ->get(route('user.home'))
            ->assertOk()
            ->assertSee('Film Sedang Tayang')
            ->assertDontSee('Film Arsip');

        $this->actingAs($user)
            ->get(route('movies.show', $activeMovie))
            ->assertOk()
            ->assertSee('Film Sedang Tayang')
            ->assertSee('Studio Utama')
            ->assertSee('60.000');
    }

    public function test_09_user_can_book_tickets_with_server_price_and_quota_validation(): void
    {
        $user = $this->createUser();
        $movie = $this->createMovie();
        $schedule = $this->createSchedule($movie, [
            'ticket_price' => 55000,
            'seat_quota' => 5,
        ]);

        $overQuotaResponse = $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'schedule_id' => $schedule->id,
                'quantity' => 6,
            ]);
        $overQuotaResponse->assertSessionHasErrors('quantity');

        $response = $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'schedule_id' => $schedule->id,
                'quantity' => 3,
                'total_price' => 1, // Harus diabaikan dan dihitung di server.
                'status' => Booking::STATUS_DIKONFIRMASI, // Harus dipaksa menjadi menunggu.
            ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('user.bookings.show', $booking));

        $this->assertSame($user->id, $booking->user_id);
        $this->assertSame(3, $booking->quantity);
        $this->assertSame('165000.00', $booking->total_price);
        $this->assertSame(Booking::STATUS_MENUNGGU, $booking->status);
        $this->assertSame(2, $schedule->remainingQuota());
    }

    public function test_10_user_only_sees_their_own_booking_history(): void
    {
        $userA = $this->createUser('usera@bioskop.test');
        $userB = $this->createUser('userb@bioskop.test');
        $movie = $this->createMovie();
        $schedule = $this->createSchedule($movie);

        Booking::create([
            'booking_code' => 'BK-USER-A',
            'user_id' => $userA->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now(),
            'quantity' => 1,
            'total_price' => 50000,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        Booking::create([
            'booking_code' => 'BK-USER-B',
            'user_id' => $userB->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now(),
            'quantity' => 2,
            'total_price' => 100000,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        $this->actingAs($userA)
            ->get(route('user.bookings.index'))
            ->assertOk()
            ->assertSee('BK-USER-A')
            ->assertDontSee('BK-USER-B');
    }

    public function test_11_user_cannot_view_or_cancel_another_users_booking_and_can_cancel_own_pending(): void
    {
        $userA = $this->createUser('a@bioskop.test');
        $userB = $this->createUser('b@bioskop.test');
        $movie = $this->createMovie();
        $schedule = $this->createSchedule($movie);

        $bookingB = Booking::create([
            'booking_code' => 'BK-MILIK-B',
            'user_id' => $userB->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now(),
            'quantity' => 2,
            'total_price' => 100000,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        $this->actingAs($userA)
            ->get(route('user.bookings.show', $bookingB))
            ->assertForbidden();

        $this->actingAs($userA)
            ->patch(route('user.bookings.cancel', $bookingB))
            ->assertForbidden();

        $this->actingAs($userB)
            ->patch(route('user.bookings.cancel', $bookingB))
            ->assertRedirect(route('user.bookings.index'))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_DIBATALKAN, $bookingB->fresh()->status);

        $confirmedBooking = Booking::create([
            'booking_code' => 'BK-CONFIRMED-B',
            'user_id' => $userB->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now(),
            'quantity' => 1,
            'total_price' => 50000,
            'status' => Booking::STATUS_DIKONFIRMASI,
        ]);

        $this->actingAs($userB)
            ->patch(route('user.bookings.cancel', $confirmedBooking))
            ->assertRedirect(route('user.bookings.index'))
            ->assertSessionHas('error');

        $this->assertSame(Booking::STATUS_DIKONFIRMASI, $confirmedBooking->fresh()->status);
    }

    public function test_12_admin_can_update_booking_status(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();
        $movie = $this->createMovie();
        $schedule = $this->createSchedule($movie, ['seat_quota' => 2]);

        $booking = Booking::create([
            'booking_code' => 'BK-ADMIN-01',
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now(),
            'quantity' => 2,
            'total_price' => 100000,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('BK-ADMIN-01');

        $this->actingAs($admin)
            ->patch(route('admin.bookings.update-status', $booking), [
                'status' => Booking::STATUS_DIKONFIRMASI,
            ])
            ->assertRedirect(route('admin.bookings.index'))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_DIKONFIRMASI, $booking->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.update-status', $booking), [
                'status' => Booking::STATUS_DIBATALKAN,
            ])
            ->assertRedirect(route('admin.bookings.index'))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_DIBATALKAN, $booking->fresh()->status);
    }

    public function test_13_user_logout_terminates_session(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get(route('user.bookings.index'))
            ->assertRedirect(route('login'));
    }
}
