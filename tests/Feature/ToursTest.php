<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToursTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_tours_index_shows_active_tours_only(): void
    {
        $activeTour = Tour::query()->create([
            'title' => 'Active Tour',
            'slug' => 'active-tour',
            'price' => 1000000,
            'location' => 'Da Nang',
            'duration' => 3,
            'max_people' => 10,
            'status' => 'ACTIVE',
        ]);

        Tour::query()->create([
            'title' => 'Draft Tour',
            'slug' => 'draft-tour',
            'price' => 1000000,
            'location' => 'Da Nang',
            'duration' => 3,
            'max_people' => 10,
            'status' => 'DRAFT',
        ]);

        $response = $this->get(route('tours.index'));

        $response->assertOk();
        $response->assertSee($activeTour->title);
        $response->assertDontSee('Draft Tour');
    }

    public function test_public_tour_detail_requires_active_slug(): void
    {
        Tour::query()->create([
            'title' => 'Draft Tour',
            'slug' => 'draft-tour',
            'price' => 1000000,
            'location' => 'Da Nang',
            'duration' => 3,
            'max_people' => 10,
            'status' => 'DRAFT',
        ]);

        $response = $this->get('/tours/draft-tour');

        $response->assertNotFound();
    }

    public function test_admin_can_access_tour_management(): void
    {
        $admin = User::factory()->create([
            'role' => 'ADMIN',
            'phone' => '0909999991',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.tours.index'));

        $response->assertOk();
    }

    public function test_normal_user_cannot_access_tour_management(): void
    {
        $user = User::factory()->create([
            'role' => 'USER',
            'phone' => '0909999992',
        ]);

        $response = $this->actingAs($user)->get(route('admin.tours.index'));

        $response->assertForbidden();
    }
}
