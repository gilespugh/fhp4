<?php

namespace Database\Seeders;

use App\Models\ImagePerson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImagePersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ImagePerson::factory()->count(10)->create();
    }
}
