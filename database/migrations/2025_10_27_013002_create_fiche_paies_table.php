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
        Schema::create('fiche_paies', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_teacher')->constrained('teachers');
        $table->string('mois'); // Format: '2024-01'
        $table->date('date_paiement');
        $table->decimal('montant_paye', 10, 2);
        $table->timestamps();

        $table->unique(['id_teacher', 'mois']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiche_paies');
    }
};
