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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
             $table->foreignId('id_filiere')->constrained('filieres');
            $table->foreignId('id_niveau')->constrained('levels');
             $table->foreignId('id_year')->constrained('academic_years');
            $table->timestamps();

              $table->index(['id_filiere', 'id_niveau']);
             $table->index(['id_filiere', 'id_niveau', 'id_year']);
            $table->unique(['name', 'id_year']); // Nom unique par année
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
