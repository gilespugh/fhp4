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
        Schema::create('marriage_people', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('person_id');
            $table->foreignId('spouse_id');
            $table->string('partner_type')->nullable();
            $table->date('marriage_date')->nullable();
            $table->string('marriage_location')->nullable();
            $table->date('divorce_date')->nullable();            
            $table->string('sources')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marriage_people');
    }
};
