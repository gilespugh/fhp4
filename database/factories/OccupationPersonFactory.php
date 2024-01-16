<?php

namespace Database\Factories;

use App\Models\Person;
use App\Models\Occupation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OccupationPerson>
 */
class OccupationPersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'occupation_id' => Occupation::factory(),
            'person_id' => Person::factory(),
            'occupation_role' => $this->faker->word,
            'start_date' => $this->faker->date,
            'end_date' => $this->faker->date,
        ];
    }
}
