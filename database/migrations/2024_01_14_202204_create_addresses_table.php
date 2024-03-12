<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('building_name_no');
            $table->string('road_name');
            $table->string('village_area_of_town');
            $table->string('town_city');
            $table->string('county_state');
            $table->string('postal_code');
            $table->string('country');
            $table->string('landline_telephone');
            $table->string('mobile_telephone');
            $table->string('email');
            $table->string('other_address_details');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
