<?php

namespace Database\Seeders;

use App\Models\DocumentPerson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentPersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DocumentPerson::factory()->count(10)->create();
        
    }
}
