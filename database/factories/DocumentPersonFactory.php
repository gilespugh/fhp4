<?php

namespace Database\Factories;

use App\Models\Person;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DocumentPerson>
 */
class DocumentPersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'document_id' => Document::inRandomOrder()->first()->id,
            'person_id' => Person::inRandomOrder()->first()->id,
        ];
    }
}
