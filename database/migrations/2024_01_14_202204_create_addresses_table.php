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
            $table->foreignId('user_id');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('building_name')->nullable();
            $table->string('number_road_name');
            $table->string('village_area_of_town')->nullable();
            $table->string('town_city');
            $table->string('county_state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country');
            $table->string('landline_telephone')->nullable();
            $table->string('mobile_telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('other_address_details')->nullable();
            $table->text('sources')->nullable();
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
