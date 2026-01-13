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
        Schema::create('affectation_cours', function (Blueprint $table) {
            $table->id();
             $table->foreignId('id_matiere')->constrained('matieres');
        $table->foreignId('id_classe')->constrained('classes');
        $table->foreignId('id_teacher')->constrained('teachers');
        $table->foreignId('id_semestre')->constrained('semesters');
        $table->integer('coefficient');
        $table->integer('volume_horaire');
            $table->timestamps();

         $table->unique(['id_matiere', 'id_classe', 'id_teacher']); // Évite les doublons
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectation_cours');
    }
};
