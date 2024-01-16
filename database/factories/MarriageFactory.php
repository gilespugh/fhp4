<?php

namespace Database\Factories;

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
            'married'=> $this->faker->boolean,
            'civil_partner'=> $this->faker->boolean,
            'long_term_relationship'=> $this->faker->boolean,
            'marriage_date'=> $this->faker->date,
            'marriage_location'=> $this->faker->city,
            'divorce_date'=> $this->faker->date,
        ];
    }
}
