<?php

namespace Tests\Feature;

use App\Jobs\SendBookingEmailJob;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_booking_and_calculate_total_price()
    {
        Queue::fake(); 
        
        $room = Room::factory()->create(['price_per_night' => 100]);

        $response = $this->postJson('/api/bookings', [
            'room_id' => $room->id,
            'user_name' => 'John Doe',
            'user_email' => 'john@example.com',
            'check_in_date' => now()->addDays(1)->format('Y-m-d'),
            'check_out_date' => now()->addDays(4)->format('Y-m-d'),
        ]);

        $response->assertStatus(201);
        
        $this->assertDatabaseHas('bookings', [
            'room_id' => $room->id,
            'total_price' => 300,
        ]);
    }

    public function test_prevents_overlapping_bookings()
    {
        $room = Room::factory()->create();
        
        Booking::factory()->create([
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(1)->format('Y-m-d'),
            'check_out_date' => now()->addDays(5)->format('Y-m-d'),
            'status' => 'confirmed'
        ]);

        $response = $this->postJson('/api/bookings', [
            'room_id' => $room->id,
            'user_name' => 'Jane Doe',
            'user_email' => 'jane@example.com',
            'check_in_date' => now()->addDays(3)->format('Y-m-d'),
            'check_out_date' => now()->addDays(7)->format('Y-m-d'),
        ]);

        $response->assertStatus(422)
                 ->assertJsonFragment(['message' => __('responses.room_unavailable')]);
    }

    public function test_dispatches_email_job_after_booking()
    {
        Queue::fake();
        $room = Room::factory()->create();

        $this->postJson('/api/bookings', [
            'room_id' => $room->id,
            'user_name' => 'Test Job',
            'user_email' => 'job@example.com',
            'check_in_date' => now()->addDays(1)->format('Y-m-d'),
            'check_out_date' => now()->addDays(3)->format('Y-m-d'),
        ]);

        Queue::assertPushed(SendBookingEmailJob::class);
    }

    public function test_only_admin_can_update_booking_status()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $normalUser = User::factory()->create(['is_admin' => false]);
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->actingAs($normalUser, 'sanctum')
             ->putJson("/api/bookings/{$booking->id}", ['status' => 'confirmed'])
             ->assertStatus(403);

        $this->actingAs($admin, 'sanctum')
             ->putJson("/api/bookings/{$booking->id}", ['status' => 'confirmed'])
             ->assertStatus(200);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'confirmed'
        ]);
    }

    public function test_only_admin_can_delete_booking()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $normalUser = User::factory()->create(['is_admin' => false]);
        $booking = Booking::factory()->create();

        $this->actingAs($normalUser, 'sanctum')
             ->deleteJson("/api/bookings/{$booking->id}")
             ->assertStatus(403);

        $this->actingAs($admin, 'sanctum')
             ->deleteJson("/api/bookings/{$booking->id}")
             ->assertStatus(200);

        $this->assertDatabaseMissing('bookings', [
            'id' => $booking->id
        ]);
    }
}
