<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_with_stats(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Admin Dashboard');
    }

    public function test_admin_can_update_booking_status(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Booking Admin',
            'slug' => 'tour-booking-admin',
            'price' => 1000000,
            'location' => 'Da Nang',
            'duration' => 3,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);
        $booking = Booking::query()->create([
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->addDays(3)->toDateString(),
            'number_of_people' => 1,
            'total_price' => 1000000,
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.bookings.update', $booking), [
            'status' => 'COMPLETED',
        ]);

        $response->assertRedirect(route('admin.bookings.index'));
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'COMPLETED',
        ]);
    }

    public function test_admin_can_update_user_role(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $user = User::factory()->create(['role' => 'USER']);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'role' => 'STAFF',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'STAFF',
        ]);
    }

    public function test_normal_user_cannot_access_admin_booking_management(): void
    {
        $user = User::factory()->create(['role' => 'USER']);

        $response = $this->actingAs($user)->get(route('admin.bookings.index'));

        $response->assertForbidden();
    }
}
