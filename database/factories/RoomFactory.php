<?php

namespace Database\Factories;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hotel_id' => Hotel::factory(),
            'room_number' => (string) fake()->unique()->numberBetween(100, 9999),
            'capacity' => fake()->numberBetween(1, 4),
            'price_per_night' => fake()->randomElement([50, 100, 150, 200, 350, 500]),
        ];
    }
}
