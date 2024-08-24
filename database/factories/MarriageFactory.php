<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Marriage>
 */
class MarriageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'partner_type' => $this->faker->randomElement(['married', 'civil_partner', 'long_term_relationship']),
            'marriage_date'=> $this->faker->date,
            'marriage_location'=> $this->faker->city,
            'divorce_date'=> $this->faker->date,
            'sources' => $this->faker->sentence,
        ];
    }
}
