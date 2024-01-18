<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Child;
use App\Models\Image;
use App\Models\Father;
use App\Models\Mother;
use App\Models\Person;
use App\Models\Source;
use App\Models\Address;
use App\Models\Document;
use App\Models\Marriage;
use App\Models\Occupation;
use App\Models\ImagePerson;
use App\Models\SourcePerson;
use App\Models\AddressPerson;
use App\Models\DocumentPerson;
use App\Models\MarriagePerson;
use Illuminate\Database\Seeder;
use App\Models\OccupationPerson;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * @return void
     */
    public function run()
    {
        Address::factory()->count(10)->create();
        AddressPerson::factory()->count(10)->create();
        Child::factory()->count(10)->create();
        Document::factory()->count(10)->create();
        DocumentPerson::factory()->count(10)->create();
        Image::factory()->count(10)->create();
        ImagePerson::factory()->count(10)->create();
        Marriage::factory()->count(10)->create();
        MarriagePerson::factory()->count(10)->create();
        Occupation::factory()->count(10)->create();
        OccupationPerson::factory()->count(10)->create();
        Person::factory()->count(10)->create();
        Source::factory()->count(10)->create();
        SourcePerson::factory()->count(10)->create();

    }
}
