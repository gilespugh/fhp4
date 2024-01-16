<?php

namespace Database\Factories;

use App\Models\Image;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ImagePerson>
 */
class ImagePersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'document_id' => Image::factory(),
            'person_id' => Person::factory(),
        ];
    }
}
