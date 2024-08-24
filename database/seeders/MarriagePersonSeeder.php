<?php

namespace Database\Seeders;

use App\Models\MarriagePerson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarriagePersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MarriagePerson::factory()->count(10)->create();
    }
}
