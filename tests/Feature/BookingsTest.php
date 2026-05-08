<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_booking_from_tour_page(): void
    {
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Da Nang',
            'slug' => 'tour-da-nang',
            'price' => 2000000,
            'location' => 'Da Nang',
            'duration' => 3,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);

        $response = $this->actingAs($user)->post(route('bookings.store', $tour), [
            'travel_date' => now()->addDays(5)->toDateString(),
            'number_of_people' => 2,
            'customers' => [
                [
                    'full_name' => 'Nguyen Van A',
                    'gender' => 'MALE',
                    'date_of_birth' => '1995-01-01',
                ],
                [
                    'full_name' => 'Tran Thi B',
                    'gender' => 'FEMALE',
                    'date_of_birth' => '1996-02-02',
                ],
            ],
        ]);

        $booking = Booking::query()->first();

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'number_of_people' => 2,
            'status' => 'PENDING',
        ]);
        $this->assertDatabaseCount('booking_customers', 2);
    }

    public function test_booking_customer_count_must_match_number_of_people(): void
    {
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Ha Long',
            'slug' => 'tour-ha-long',
            'price' => 2500000,
            'location' => 'Ha Long',
            'duration' => 3,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);

        $response = $this->from(route('tours.show', $tour->slug))
            ->actingAs($user)
            ->post(route('bookings.store', $tour), [
                'travel_date' => now()->addDays(5)->toDateString(),
                'number_of_people' => 2,
                'customers' => [
                    [
                        'full_name' => 'Nguyen Van A',
                        'gender' => 'MALE',
                        'date_of_birth' => '1995-01-01',
                    ],
                ],
            ]);

        $response->assertRedirect(route('tours.show', $tour->slug));
        $response->assertSessionHasErrors('customers');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_user_can_only_view_their_own_booking(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Nha Trang',
            'slug' => 'tour-nha-trang',
            'price' => 3000000,
            'location' => 'Nha Trang',
            'duration' => 4,
            'max_people' => 6,
            'status' => 'ACTIVE',
        ]);

        $booking = Booking::query()->create([
            'user_id' => $owner->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->addDays(7)->toDateString(),
            'number_of_people' => 1,
            'total_price' => 3000000,
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($otherUser)->get(route('bookings.show', $booking));

        $response->assertForbidden();
    }
}
