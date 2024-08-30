<?php

use App\Models\Person;
use App\Models\Marriage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('marriage_person', function (Blueprint $table) {
            $table->id();

            $table->foreignId('marriage_id')
            ->constrained()
            ->onDelete('cascade')
            ->unique();
      
            $table->foreignId('person_id')
            ->constrained()
            ->onDelete('cascade')
            ->unique();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marriage_person');
    }
};
