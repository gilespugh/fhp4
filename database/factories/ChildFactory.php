<?php

namespace Database\Factories;

use App\Models\Person;
use App\Models\Marriage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Child>
 */
class ChildFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'marriage_id' => Marriage::factory(),
            'person_id' => Person::factory(),
        ];
    }
}
