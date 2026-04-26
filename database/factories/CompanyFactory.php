<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->company(),
            'tone_of_voice' => fake()->randomElement([
                'Zakelijk en vriendelijk',
                'Persoonlijk en warm',
                'Professioneel en direct',
            ]),
            'auto_reply_enabled' => fake()->boolean(),
        ];
    }
}
