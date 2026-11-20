<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'early_bird_price' => fake()->randomElement([5000, 8000, 10000, 15000]),
            'price_multiplier' => fake()->randomElement([1.2, 1.25, 1.5, 2.0]),
            'early_bird_until' => fake()->optional(0.7)->dateTimeBetween('-10 days', '+14 days'),
        ];
    }
}