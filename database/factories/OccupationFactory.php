<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Occupation>
 */
class OccupationFactory extends Factory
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
            'person_id' => Person::inRandomOrder()->first()->id,
            'role' => $this->faker->word,
            'organisation' => $this->faker->word,
            'comments' => $this->faker->word,
            'start_date'  => $this->faker->date,
            'end_date'  => $this->faker->date,
            'sources' => $this->faker->sentence,
        ];
    }
}
