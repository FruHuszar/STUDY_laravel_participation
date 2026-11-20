<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-15 days', 'now');

        return [
            'user_id' => User::factory(),
            'event_id' => Event::factory(),
            'datetime' => fake()->dateTimeBetween('+1 day', '+30 days'),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}