<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_review_completed_booking(): void
    {
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Review',
            'slug' => 'tour-review',
            'price' => 1000000,
            'location' => 'Da Lat',
            'duration' => 3,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);
        $booking = Booking::query()->create([
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->subDays(5)->toDateString(),
            'number_of_people' => 1,
            'total_price' => 1000000,
            'status' => 'COMPLETED',
        ]);

        $response = $this->actingAs($user)->post(route('reviews.store', $booking), [
            'rating' => 5,
            'comment' => 'Chuyen di rat on, huong dan vien nhiet tinh va lich trinh hop ly.',
        ]);

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertDatabaseHas('reviews', [
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'rating' => 5,
            'status' => 'APPROVED',
        ]);
    }

    public function test_user_cannot_review_non_completed_booking(): void
    {
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Pending Review',
            'slug' => 'tour-pending-review',
            'price' => 1000000,
            'location' => 'Hue',
            'duration' => 2,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);
        $booking = Booking::query()->create([
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->subDays(1)->toDateString(),
            'number_of_people' => 1,
            'total_price' => 1000000,
            'status' => 'CONFIRMED',
        ]);

        $response = $this->actingAs($user)->post(route('reviews.store', $booking), [
            'rating' => 4,
            'comment' => 'Toi chua duoc review booking nay.',
        ]);

        $response->assertSessionHasErrors('review');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_admin_can_hide_review(): void
    {
        $admin = User::factory()->create([
            'role' => 'ADMIN',
        ]);
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Admin Review',
            'slug' => 'tour-admin-review',
            'price' => 2000000,
            'location' => 'Ha Long',
            'duration' => 3,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);
        $booking = Booking::query()->create([
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->subDays(5)->toDateString(),
            'number_of_people' => 1,
            'total_price' => 2000000,
            'status' => 'COMPLETED',
        ]);
        $review = Review::query()->create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'rating' => 4,
            'comment' => 'Review can duoc admin dieu chinh.',
            'status' => 'APPROVED',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.reviews.update', $review), [
            'status' => 'HIDDEN',
        ]);

        $response->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'status' => 'HIDDEN',
        ]);
    }
}
