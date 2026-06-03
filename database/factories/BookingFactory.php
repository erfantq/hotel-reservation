<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = fake()->dateTimeBetween('-1 month', '+1 month');
        
        $days = fake()->numberBetween(1, 5);
        $checkOut = (clone $checkIn)->modify("+$days days");

        return [
            'room_id' => Room::factory(),
            'user_name' => fake()->name(),
            'user_email' => fake()->safeEmail(),
            'check_in_date' => $checkIn->format('Y-m-d'),
            'check_out_date' => $checkOut->format('Y-m-d'),
            'total_price' => fake()->randomElement([200, 350, 500, 750, 1000]), 
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
