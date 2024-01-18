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
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_names', 2000);
            $table->string('previous_or_maiden_names', 2000);
            $table->string('previous_name2', 2000);
            $table->string('nickname', 1000);
            $table->string('gender');
            $table->date('date_of_birth');
            $table->string('place_of_birth');
            $table->date('date_of_death');
            $table->string('place_of_death');
            $table->boolean('adopted');
            // $table->foreignId('father_person_id');
            // $table->foreignId('mother_person_id');
            $table->string('qualifs_medals');
            $table->string('country_of_domicile');
            $table->text('comment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
