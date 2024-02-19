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
            $table->string('title')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_names', 2000)->nullable();
            $table->string('previous_or_maiden_name', 2000)->nullable();
            $table->string('previous_name2', 2000)->nullable();
            $table->string('nickname', 1000)->nullable();
            $table->string('gender')->nullable();
            $table->date('date_of_birth');
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_death')->nullable();
            $table->string('place_of_death')->nullable();
            $table->boolean('adopted')->nullable();
            $table->string('father_first_name')->nullable();
            $table->string('father_last_name')->nullable();
            $table->string('mother_first_name')->nullable();
            $table->string('mother_last_name')->nullable();
            $table->unsignedBigInteger('father_id')->nullable();
            $table->unsignedBigInteger('mother_id')->nullable();
            $table->string('qualifs_medals')->nullable();
            $table->string('country_of_domicile')->nullable();
            $table->string('principal_occupation')->nullable();
            $table->text('comment')->nullable();
            $table->text('sources')->nullable();
            $table->string('partner_type')->nullable();
            $table->date('date_of_marriage')->nullable();
            $table->string('place_of_marriage')->nullable();
            $table->date('date_of_divorce')->nullable();
            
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
