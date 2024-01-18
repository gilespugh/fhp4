<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'building_name_no' => $this->faker->numerify,
            'road_name' => $this->faker->streetName,
            'village_area_of_town' => $this->faker->city,
            'town_city' => $this->faker->city,
            'county_state' => $this->faker->word,
            'postal_code' => $this->faker->postcode,
            'country' => $this->faker->country,
            'landline_telephone' => $this->faker->numerify,
            'mobile_telephone' => $this->faker->numerify,
            'email' => $this->faker->email,
            'other_address_details' => $this->faker->sentence,
        ];
    }
}
