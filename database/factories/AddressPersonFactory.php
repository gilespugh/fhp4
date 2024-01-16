<?php

namespace Database\Factories;

use App\Models\Person;
use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AddressPerson>
 */
class AddressPersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'address_id'=> Address::factory(),
            'person_id'=> Person::factory(),
            'start_date' => $this->faker->date,
            'end_date' => $this->faker->date,

        ];
    }
}
