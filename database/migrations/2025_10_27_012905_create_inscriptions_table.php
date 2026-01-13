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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('id_etudiant')->constrained('students');
        $table->foreignId('id_classe')->nullable()->constrained('classes');
        $table->date('date_inscription');
        $table->foreignId('id_year')->constrained('academic_years');
        $table->enum('statut', ['actif', 'inactif', 'abandon', 'diplome'])->default('actif');


        $table->unique(['id_etudiant', 'id_year']); // Un étudiant ne peut s'inscrire qu'une fois par an
        $table->index('id_etudiant');
        $table->index('id_classe');
        $table->index('id_year');
        $table->index('statut');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
