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
        Schema::create('presence_profs', function (Blueprint $table) {
            $table->id();
        $table->foreignId('id_teacher')->constrained('teachers');
        $table->foreignId('id_seance')->constrained('seance_cours');
        $table->boolean('is_present')->default(false);
        $table->boolean('is_valid')->default(false);
        $table->timestamps();

        // Index
        $table->unique(['id_teacher', 'id_seance']); // Évite les doublons
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presence_profs');
    }
};
