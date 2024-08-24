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
        // run UserSeeder first php artisan db:seed - -class=UserSeeder
        $this->call([
            UserSeeder::class,
            PersonSeeder::class,
            AddressSeeder::class,
            DocumentSeeder::class,
            ImageSeeder::class,
            MarriageSeeder::class,
            OccupationSeeder::class,            
            AddressPersonSeeder::class,
            DocumentPersonSeeder::class,
            ImagePersonSeeder::class,
            MarriagePersonSeeder::class,
        ]);
        
    }
}
