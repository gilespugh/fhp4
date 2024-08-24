<?php

namespace Database\Factories;

use App\Models\User;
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
            'user_id' => User::inRandomOrder()->first()->id,
            'start_date'  => $this->faker->date,
            'end_date'  => $this->faker->date,
            'building_name' => $this->faker->streetSuffix,
            'number_road_name' => $this->faker->streetName,
            'village_area_of_town' => $this->faker->city,
            'town_city' => $this->faker->city,
            'county_state' => $this->faker->county,
            'postal_code' => $this->faker->postcode,
            'country' => $this->faker->country,
            'landline_telephone' => $this->faker->phoneNumber,
            'mobile_telephone' => $this->faker->e164PhoneNumber,
            'email' => $this->faker->email,
            'other_address_details' => $this->faker->text,
            'sources' => $this->faker->text,
        ];
    }
}
