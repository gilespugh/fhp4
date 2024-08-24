<?php

namespace Database\Seeders;

use App\Models\AddressPerson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddressPersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AddressPerson::factory()->count(10)->create();
    }
}
