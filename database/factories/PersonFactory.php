<?php

namespace Database\Factories;

use App\Models\User;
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
            'user_id' => User::inRandomOrder()->first()->id,
            'title' => $this->faker->title,
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'middle_names' => $this->faker->firstName,
            'previous_or_maiden_name' => $this->faker->lastName,
            'previous_name2' => $this->faker->lastName,
            'nickname' => $this->faker->firstName,
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'date_of_birth' => $this->faker->date,
            'place_of_birth' => $this->faker->city,
            'date_of_death' => $this->faker->date,
            'place_of_death' => $this->faker->city,
            'adopted' => $this->faker->boolean,
            'father_first_name' => $this->faker->firstNameMale,
            'father_last_name' => $this->faker->lastName,
            'mother_first_name' => $this->faker->firstNameFemale,
            'mother_last_name' => $this->faker->lastName,
            'father_id' => $this->faker->numerify,
            'mother_id'=> $this->faker->numerify,
            'qualifs_medals' => $this->faker->randomLetter,
            'country_of_domicile' => $this->faker->country,
            'principal_occupation' => $this->faker->jobTitle,
            'comment' => $this->faker->sentence,
            'sources' => $this->faker->sentence,
        ];
    }
}
