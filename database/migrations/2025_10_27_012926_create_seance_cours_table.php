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
        Schema::create('seance_cours', function (Blueprint $table) {
            $table->id();
             $table->foreignId('id_affectation')->constrained('affectation_cours');
            $table->date('date_seance');
            $table->time('Heure_Debut_Prevue');
             $table->time('Heure_Fin_Prevue');
            $table->string('Salle_Prevue');
            $table->enum('Statut', ['planifié', 'effectué', 'annulé', 'reporté'])->default('planifié');
            $table->timestamps();

        // Index pour recherches temporelles
        $table->index(['date_seance', 'Statut']);
        $table->index(['id_affectation', 'date_seance']);
        $table->index('date_seance');   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seance_cours');
    }
};
