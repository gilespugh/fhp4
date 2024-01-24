<?php

namespace Database\Factories;

use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Person>
 */
class PersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->word,
            'first_name' => $this->faker->word,
            'last_name' => $this->faker->word,
            'middle_names' => $this->faker->sentence,
            'previous_or_maiden_names' => $this->faker->word,
            'previous_name2' => $this->faker->word,
            'nickname' => $this->faker->word,
            'gender' => $this->faker->word,
            'date_of_birth' => $this->faker->date,
            'place_of_birth' => $this->faker->city,
            'date_of_death' => $this->faker->date,
            'place_of_death' => $this->faker->city,
            'adopted' => $this->faker->boolean,
            'father_first_name' => $this->faker->word,
            'father_last_name' => $this->faker->word,
            'mother_first_name' => $this->faker->word,
            'mother_last_name' => $this->faker->word,
            'father_id' => $this->faker->numerify,
            'mother_id'=> $this->faker->numerify,
            'qualifs_medals' => $this->faker->randomLetter,
            'country_of_domicile' => $this->faker->country,
            'comment' => $this->faker->sentence,
        ];
    }
}
