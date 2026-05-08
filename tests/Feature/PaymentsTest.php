<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_pending_payment_for_own_booking(): void
    {
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Payment',
            'slug' => 'tour-payment',
            'price' => 2000000,
            'location' => 'Da Nang',
            'duration' => 3,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);
        $booking = Booking::query()->create([
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->addDays(5)->toDateString(),
            'number_of_people' => 2,
            'total_price' => 4000000,
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($user)->post(route('payments.store', $booking), [
            'method' => 'MOMO',
        ]);

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'method' => 'MOMO',
            'status' => 'PENDING',
        ]);
    }

    public function test_user_cannot_create_payment_for_another_users_booking(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Ownership',
            'slug' => 'tour-ownership',
            'price' => 1000000,
            'location' => 'Hue',
            'duration' => 2,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);
        $booking = Booking::query()->create([
            'user_id' => $owner->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->addDays(5)->toDateString(),
            'number_of_people' => 1,
            'total_price' => 1000000,
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($otherUser)->post(route('payments.store', $booking), [
            'method' => 'MOMO',
        ]);

        $response->assertForbidden();
    }

    public function test_admin_can_confirm_payment_and_booking_becomes_confirmed(): void
    {
        $admin = User::factory()->create([
            'role' => 'ADMIN',
        ]);
        $user = User::factory()->create();
        $tour = Tour::query()->create([
            'title' => 'Tour Confirm',
            'slug' => 'tour-confirm',
            'price' => 1500000,
            'location' => 'Nha Trang',
            'duration' => 3,
            'max_people' => 5,
            'status' => 'ACTIVE',
        ]);
        $booking = Booking::query()->create([
            'user_id' => $user->id,
            'tour_id' => $tour->id,
            'travel_date' => now()->addDays(5)->toDateString(),
            'number_of_people' => 2,
            'total_price' => 3000000,
            'status' => 'PENDING',
        ]);
        $payment = Payment::query()->create([
            'booking_id' => $booking->id,
            'amount' => 3000000,
            'method' => 'BANK_TRANSFER',
            'status' => 'PENDING',
            'transaction_code' => 'PAY-TEST-1',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.payments.update', $payment), [
            'status' => 'PAID',
        ]);

        $response->assertRedirect(route('admin.payments.index'));
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'PAID',
        ]);
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'CONFIRMED',
        ]);
    }
}
